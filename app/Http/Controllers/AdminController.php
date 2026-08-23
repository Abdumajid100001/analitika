<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\FormSubmission;
use App\Models\LibraryReport;
use App\Models\School;
use App\Models\SchoolForm;
use App\Models\User;
use App\Models\CustomFormField;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;

class AdminController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless(
            $request->user() && $request->user()->role === 'admin',
            403
        );
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('admin.index', $this->templateData());
    }

    public function getLibraryFormConfig(): array
    {
        $baseFields = [
            'institution_name' => ['label' => 'Номи муассиса', 'type' => 'text', 'group' => 'Умумӣ', 'required' => true],
            'address' => ['label' => 'Суроғаи муассиса', 'type' => 'text', 'group' => 'Умумӣ', 'required' => true],
            'school_number' => ['label' => 'Рақами мактаб', 'type' => 'number', 'group' => 'Умумӣ', 'required' => true],
        ];

        $customFieldsDB = CustomFormField::orderBy('order')->get();

        $customFields = [];
        foreach ($customFieldsDB as $field) {
            $key = 'custom_' . $field->id;
            $customFields[$key] = [
                'label' => $field->label,
                'type' => $field->type,
                'options' => $field->options,
                'required' => $field->required,
                'group' => 'Иловагӣ (Дополнительные)',
                'is_custom' => true,
            ];
        }

        return array_merge($baseFields, $customFields);
    }

    public function storeCustomField(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'form_key' => ['required', 'in:' . implode(',', array_keys(CustomFormField::FORMS))],
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,number,textarea',
        ]);

        CustomFormField::create([
            'form_key' => $data['form_key'],
            'label' => $data['label'],
            'type' => $data['type'],
            'required' => $request->has('required'),
            // Порядок ведём внутри формы, а не сквозной
            'order' => CustomFormField::where('form_key', $data['form_key'])->max('order') + 1,
        ]);

        return back()->with('status', 'Поле добавлено в форму «' . CustomFormField::FORMS[$data['form_key']] . '».');
    }

    public function destroyCustomField(Request $request, $id): RedirectResponse
    {
        $this->authorizeAdmin($request);
        CustomFormField::findOrFail($id)->delete();
        return back()->with('status', 'Поле удалено.');
    }

    public function storeAnketa(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'data' => ['required', 'array'],
        ]);

        SchoolForm::updateOrCreate(
            ['type' => 'questionnaire', 'school_id' => null],
            [
                'data' => $validated['data'],
                'submitted_at' => now(),
            ]
        );

        return back()->with('status', 'Анкета библиотеки успешно сохранена.');
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $message = 'Ваша заявка одобрена. Доступ к личному кабинету разрешён.';

        $user->update([
            'registration_status' => 'approved',
            'approved_at' => now(),
            'access_message' => $message,
        ]);

        try {
            Mail::raw($message, function ($mail) use ($user) {
                $mail->to($user->email)
                    ->subject('Доступ к личному кабинету разрешён');
            });
        } catch (\Throwable $exception) {
            Log::warning('Не удалось отправить письмо об одобрении заявки.', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return back()->with('status', 'Заявка одобрена.');
    }

    public function updateUserStatus(Request $request, User $user): JsonResponse
    {
        $this->authorizeAdmin($request);

        abort_if($user->role === 'admin', 422, 'Нельзя изменить статус администратора.');

        $status = $request->validate([
            'status' => ['required', 'in:approved,blocked'],
        ])['status'];

        if ($status === 'approved') {
            $message = 'Ваша заявка одобрена. Доступ к личному кабинету разрешён.';

            $user->update([
                'registration_status' => 'approved',
                'approved_at' => now(),
                'access_message' => $message,
            ]);

            try {
                Mail::raw($message, function ($mail) use ($user) {
                    $mail->to($user->email)->subject('Доступ к личному кабинету разрешён');
                });
            } catch (\Throwable $exception) {
                Log::warning('Не удалось отправить письмо.', [
                    'user_id' => $user->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        } else {
            $user->update([
                'registration_status' => 'blocked',
                'access_message' => null,
            ]);
        }

        return response()->json([
            'ok' => true,
            'status' => $user->registration_status,
        ]);
    }

    public function destroyUser(Request $request, User $user): JsonResponse
    {
        $this->authorizeAdmin($request);
        abort_if($user->role === 'admin', 422, 'Нельзя удалить администратора.');
        $user->delete();
        return response()->json(['ok' => true]);
    }

    public function storeBook(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        // Колонки таблицы books: grade, title, language
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'grade' => ['nullable', 'integer', 'min:0', 'max:11'],
            'language' => ['required', 'in:tajik,russian,uzbek'],
        ]);

        // grade не nullable в БД: 0 = маводҳои таълимӣ (не привязано к классу)
        $data['grade'] = $data['grade'] ?? 0;

        Book::create($data);

        return back()->with('status', 'Учебник добавлен.');
    }

    public function updateBook(Request $request, Book $book): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'grade' => ['nullable', 'integer', 'min:0', 'max:11'],
            'language' => ['required', 'in:tajik,russian,uzbek'],
        ]);

        $data['grade'] = $data['grade'] ?? 0;
        $book->update($data);

        return back()->with('status', 'Учебник обновлён.');
    }

    public function destroyBook(Request $request, Book $book): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $title = $book->title;
        $book->delete();

        return back()->with('status', "Учебник «{$title}» удалён.");
    }

    public function language(Request $request, string $language): View
    {
        $this->authorizeAdmin($request);
        abort_unless(in_array($language, ['tajik', 'russian', 'uzbek', 'all'], true), 404);
        return view('admin.index', $this->templateData($language));
    }

    public function storeTextbook(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $book = Book::create($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'language' => ['nullable', 'string', 'max:50'],
            'quantity' => ['nullable', 'integer', 'min:0'],
        ]));

        return response()->json(['ok' => true, 'book' => $book]);
    }

    public function storeSchool(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'number' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
        ]);

        $school = School::create([
            'number' => $data['number'],
            'name' => $data['name'],
            'region' => $data['region'] ?? null,
            'status' => 'active',
        ]);

        return response()->json(['ok' => true, 'school' => $school]);
    }

    public function updateSchoolStatus(Request $request, School $school): JsonResponse
    {
        $this->authorizeAdmin($request);

        $status = $request->validate([
            'status' => ['required', 'in:new,active,review,blocked'],
        ])['status'];

        $school->update(['status' => $status]);
        return response()->json(['ok' => true, 'school' => $school]);
    }

    public function storeSchoolForm(Request $request, School $school): JsonResponse
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'type' => ['required', 'in:questionnaire,omor,report'],
            'payload' => ['required', 'array'],
        ]);

        if ($validated['type'] === 'report') {
            $validated = $request->validate([
                'type' => ['required', 'in:questionnaire,omor,report'],
                'payload.students_2027_2028' => ['required', 'integer', 'min:0'],
                'payload.stability_2027_2028' => ['required', 'string', 'max:255'],
            ]);
        }

        $form = SchoolForm::updateOrCreate(
            ['school_id' => $school->id, 'type' => $validated['type']],
            ['data' => $validated['payload'], 'submitted_at' => now()]
        );

        return response()->json(['ok' => true, 'form' => $form]);
    }

    public function purchaseRequests(Request $request): View
    {
        $this->authorizeAdmin($request);
        return view('admin.index', $this->templateData());
    }

    private function findRecordsForSchool(string $table, School $school, $userIds, int $limit = 30)
    {
        if (!\Schema::hasTable($table)) {
            return collect();
        }

        $records = collect();

        if ($userIds->isNotEmpty() && \Schema::hasColumn($table, 'user_id')) {
            $records = \DB::table($table)
                ->whereIn('user_id', $userIds)
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        }

        if ($records->isEmpty() && \Schema::hasColumn($table, 'school_id')) {
            $records = \DB::table($table)
                ->where('school_id', $school->id)
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        }

        return $records;
    }

    /*
    |--------------------------------------------------------------------------
    | ХЕЛПЕРЫ ДЛЯ СВОДНОЙ ТАБЛИЦЫ
    |--------------------------------------------------------------------------
    */

    /** Приводит название к единому виду: "Алифбо с. 1" -> "алифбос1" */
    private function normalizeTitle(?string $s): string
    {
        $s = mb_strtolower((string) $s);
        $s = str_replace(['ё', 'ҳ', 'ҷ', 'қ', 'ғ', 'ӯ', 'ӣ'], ['е', 'х', 'ч', 'к', 'г', 'у', 'и'], $s);
        $s = preg_replace('/[^a-z0-9а-я]+/u', '', $s);
        return $s;
    }

    /**
     | ГЛАВНЫЙ МЕТОД: собирает матрицы [ID_предмета][ID_школы] = значение
     | ЧИТАЕТ ДАННЫЕ НАПРЯМУЮ ИЗ ТАБЛИЦЫ report_rows
     */
        private function buildReportMatrices($schools, $schoolForms, array $catalog): array
    {
        // 1. Индекс для поиска ID книги по названию
        $titleIndex = [];
        foreach ($catalog as $c) {
            $titleIndex[$this->normalizeTitle($c['t'] ?? '')] = $c['id'];
        }

        $booksMatrix = [];    // [bookId][schoolId] = total_books
        $studentsMatrix = []; // [bookId][schoolId] = students_2026
        $needMatrix = [];     // [bookId][schoolId] = need

        // Проверяем существование таблицы
        if (!\Schema::hasTable('report_rows')) {
            return [$booksMatrix, $studentsMatrix, $needMatrix];
        }

        // Проверяем, есть ли колонка user_id (без неё мы не сможем привязать к школе)
        $hasUserId = \Schema::hasColumn('report_rows', 'user_id');
        
        // Если нет ни school_id, ни user_id, то связать данные невозможно
        // Но мы всё равно попробуем прочитать, если вдруг связь через другую таблицу
        // В данном случае будем полагаться только на user_id
        
        foreach ($schools as $school) {
            // Получаем ID всех библиотекарей этой школы
            $userIds = $school->users()->where('role', 'librarian')->pluck('id');

            if ($userIds->isEmpty()) {
                continue; // У школы нет библиотекарей, пропускаем
            }

            // Формируем запрос БЕЗ использования school_id (так как его нет)
            $query = \DB::table('report_rows');

            if ($hasUserId) {
                $query->whereIn('user_id', $userIds);
            } else {
                // Если нет даже user_id, мы не можем фильтровать по школе.
                // Это тупик, но чтобы не падать, просто пропускаем школу.
                continue; 
            }

            // Получаем все строки отчётов для библиотекарей этой школы
            $rows = $query->get();

            foreach ($rows as $row) {
                // 2. Сопоставляем предмет
                $subjectName = $row->subject ?? '';
                $itemId = null;

                // Точное совпадение
                if ($subjectName) {
                    $itemId = $titleIndex[$this->normalizeTitle($subjectName)] ?? null;
                }

                // Если не нашли точно, пробуем частичное (на всякий случай)
                if (!$itemId && $subjectName) {
                    $normSubject = $this->normalizeTitle($subjectName);
                    foreach ($titleIndex as $normTitle => $id) {
                        if (str_contains($normTitle, $normSubject) || str_contains($normSubject, $normTitle)) {
                            $itemId = $id;
                            break;
                        }
                    }
                }

                if (!$itemId) continue;

                // 3. Читаем значение "Всего книг"
                // На скриншоте колонка обрезана как "tot^", значит это total_books или total
                $totalBooks = null;
                if (isset($row->total_books)) $totalBooks = $row->total_books;
                elseif (isset($row->total)) $totalBooks = $row->total;
                
                if ($totalBooks !== null && is_numeric($totalBooks)) {
                    $booksMatrix[$itemId][$school->id] = (float) $totalBooks;
                }

                // 4. Читаем значение "Ученики" (students_2026)
                $students = null;
                if (isset($row->students_2026)) $students = $row->students_2026;
                elseif (isset($row->students)) $students = $row->students;

                if ($students !== null && is_numeric($students)) {
                    $studentsMatrix[$itemId][$school->id] = (float) $students;
                }

                // 5. Читаем "Эҳтиёҷот" (если есть)
                $need = null;
                if (isset($row->need)) $need = $row->need;
                elseif (isset($row->ehtiyoj)) $need = $row->ehtiyoj;
                elseif (isset($row->deficit)) $need = $row->deficit;

                if ($need !== null && is_numeric($need)) {
                    $needMatrix[$itemId][$school->id] = (float) $need;
                }
            }
        }

        return [$booksMatrix, $studentsMatrix, $needMatrix];
    }

    /*
    |--------------------------------------------------------------------------
    | Данные админ-панели
    |--------------------------------------------------------------------------
    */

    private function templateData(?string $language = null): array
    {
        // Предметы по возрастанию класса: 1..11, а учебные материалы
        // (grade = 0, не привязаны к классу) — в конце списка
        $ordered = fn ($query) => $query
            ->orderByRaw('grade = 0')
            ->orderBy('grade')
            ->orderBy('id');

        // 'all' — явно выбранные «все книги»; иначе один из трёх языков либо ничего
        $pickedLanguage = in_array($language, ['tajik', 'russian', 'uzbek'], true) ? $language : null;

        // Каталог: без выбранного языка показываем все учебники (там есть колонка языка)
        $books = $ordered(Book::when($pickedLanguage, fn ($q) => $q->where('language', $pickedLanguage)))->get();

        // Сводный отчёт по умолчанию строится по одному языку — в «Омор» это отдельный
        // лист на каждый язык обучения. «Все книги» показываем только по прямому выбору.
        $reportLanguage = $language === 'all' ? null : ($pickedLanguage ?: 'tajik');
        $reportBooks = $ordered(Book::when($reportLanguage, fn ($q) => $q->where('language', $reportLanguage)))->get();

        // «Все книги»: один и тот же предмет есть в нескольких каталогах, а данные
        // отчёта ищутся по названию (см. buildReportMatrices) — то есть повторные
        // строки всё равно делили бы одну ячейку. Оставляем предмет один раз.
        if ($reportLanguage === null) {
            $reportBooks = $reportBooks->unique(fn (Book $book) => $this->normalizeTitle($book->title))->values();
        }

        $catalog = $books->map(function (Book $book) {
            return [
                'id' => $book->id,
                't' => $book->title,
                'grade' => $book->grade,
                'a' => $book->author ?? '',
                'g' => 1,
                's' => '',
                'lang' => $book->language ?? '',
                'y' => $book->created_at->year,
                'norm' => 1,
            ];
        })->all();

        $users = User::with('school')->latest()->get()->map(function (User $user) {
            return [
                'id' => $user->id,
                'fio' => $user->name,
                'school' => $user->school?->name ?? 'Не указана',
                'city' => $user->school?->region ?? '—',
                'email' => $user->email,
                'role' => $user->role === 'admin' ? 'Администратор' : 'Библиотекарь',
                'date' => $user->created_at->format('d.m.Y'),
                'status' => $user->registration_status,
                'language' => $user->study_language,
            ];
        })->all();

        $approved = User::where('registration_status', 'approved')->count();

        // Колонки сводного отчёта и список школ — по возрастанию номера:
        // сначала числовые 1..84, затем именованные (Гимназия-1, Литсей-1, МХБ, Хист)
        $schools = School::with(['users' => function ($q) {
            $q->where('role', 'librarian')->latest();
        }])->get()->sortBy(fn (School $school) => [
            is_numeric($school->number) ? 0 : 1,
            is_numeric($school->number) ? (int) $school->number : 0,
            (string) $school->number,
        ])->values();

        $schoolForms = SchoolForm::whereIn('school_id', $schools->pluck('id'))
            ->get()
            ->groupBy('school_id');

        // === ЗАПУСКАЕМ СБОР МАТРИЦ ИЗ БАЗЫ ДАННЫХ ===
        // В режиме «Все книги» у предмета показываем все языки, в каталогах которых он есть
        $languagesByTitle = $reportLanguage === null
            ? Book::get(['title', 'language'])
                ->groupBy(fn (Book $book) => $this->normalizeTitle($book->title))
                ->map(fn ($group) => $group->pluck('language')->filter()->unique()->values()->all())
            : collect();

        // Колонки сводного отчёта — только школы выбранного типа обучения
        $reportSchools = $reportLanguage
            ? $schools->where('language', $reportLanguage)->values()
            : $schools;

        $reportCatalog = $reportBooks->map(fn (Book $book) => [
            'id' => $book->id,
            't' => $book->title,
            'grade' => $book->grade,
            'lang' => $book->language ?? '',
            'langs' => $languagesByTitle[$this->normalizeTitle($book->title)] ?? [],
        ])->all();

        [$booksMatrix, $studentsMatrix, $needMatrix] = $this->buildReportMatrices($schools, $schoolForms, $reportCatalog);

        $schoolsData = $schools->map(function (School $school) use ($schoolForms) {
            $forms = $schoolForms->get($school->id, collect());
            $librarian = $school->users->first();

            return [
                'id' => $school->id,
                'number' => $school->number ?? '',
                'name' => $school->name,
                'city' => $school->region ?? '',
                'region' => $school->region ?? '—',
                'lib' => $librarian?->name ?? 'Не назначен',
                'students' => 0,
                'fund' => 0,
                'status' => $school->status ?? 'active',
                'questionnaire' => $forms->firstWhere('type', 'questionnaire')?->data ?? [],
                'omor' => $forms->firstWhere('type', 'omor')?->data ?? [],
                'report' => $forms->firstWhere('type', 'report')?->data ?? [],
            ];
        })->values()->all();

        $formNames = [
            'anketa' => 'Анкета библиотеки',
            'omor' => 'Форма «Омор»',
            'report' => 'Отчётная форма',
            'materials' => 'Эҳтиёҷоти маводҳо',
        ];

        $schoolCards = $schools->map(function (School $school) use ($formNames, $schoolForms) {
            $userIds = $school->users()->pluck('id');

            $userCards = $school->users()->get()->map(function (User $user) use ($formNames) {
                $subs = FormSubmission::where('user_id', $user->id)->get();
                $forms = [];

                foreach ($formNames as $key => $name) {
                    $sub = $subs->firstWhere('form_key', $key);
                    $forms[] = [
                        'key' => $key,
                        'name' => $name,
                        'submitted' => (bool) $sub,
                        'date' => $sub ? (string) $sub->submitted_at : null,
                    ];
                }

                return ['name' => $user->name, 'email' => $user->email, 'forms' => $forms];
            });

            $reportData = ['students_2027_2028' => null, 'stability_2027_2028' => null];

            $fillFrom = function (array $arr) use (&$reportData) {
                foreach ($arr as $k => $v) {
                    if ($v === null || $v === '') continue;
                    $lk = strtolower((string) $k);

                    if ($reportData['students_2027_2028'] === null && (
                        $lk === 'students_2027' || $lk === 'students_2027_2028' ||
                        (str_contains($lk, '2027') && (str_contains($lk, 'student') || str_contains($lk, 'honanda') || str_contains($lk, 'хонанда')))
                    )) {
                        $reportData['students_2027_2028'] = $v;
                    }

                    if ($reportData['stability_2027_2028'] === null && (
                        $lk === 'stability_2027' || $lk === 'stability_2027_2028' ||
                        (str_contains($lk, '2027') && (str_contains($lk, 'stability') || str_contains($lk, 'ehtiyo'))) ||
                        str_contains($lk, 'эҳтиёҷ')
                    )) {
                        $reportData['stability_2027_2028'] = $v;
                    }
                }
            };

            $report = $schoolForms->get($school->id, collect())->firstWhere('type', 'report');

            if ($report) {
                $fillFrom(is_array($report->data) ? $report->data : (json_decode((string) $report->data, true) ?? []));
            }

            if (in_array(null, $reportData, true)) {
                foreach (['report_rows', 'library_reports'] as $table) {
                    $records = $this->findRecordsForSchool($table, $school, $userIds);

                    foreach ($records as $record) {
                        $merged = (array) $record;
                        if (isset($merged['data'])) {
                            $dec = is_array($merged['data']) ? $merged['data'] : (json_decode((string) $merged['data'], true) ?? []);
                            $merged = array_merge($merged, $dec);
                        }
                        $fillFrom($merged);
                        if (!in_array(null, $reportData, true)) break;
                    }
                    if (!in_array(null, $reportData, true)) break;
                }
            }

            return [
                'id' => $school->id,
                'number' => $school->number,
                'name' => $school->name,
                'users' => $userCards,
                'reportData' => $reportData,
            ];
        });

        return [
            // 'all' для каталога значит «без фильтра», поэтому наружу отдаём null
            'selectedLanguage' => $pickedLanguage,
            'customFields' => CustomFormField::orderBy('form_key')->orderBy('order')->get(),
            'catalogData' => $catalog,
            'reportLanguage' => $reportLanguage,
            'reportLanguageKey' => $reportLanguage ?? 'all',
            'reportCatalog' => $reportCatalog,
            'reportSchools' => $reportSchools,
            'fundData' => [],
            'usersData' => $users,
            'schools' => $schools,
            'schoolCards' => $schoolCards,
            'libraryFormConfig' => $this->getLibraryFormConfig(),
            // === ПЕРЕДАЁМ МАТРИЦЫ В ШАБЛОН ===
            'booksMatrix' => $booksMatrix,
            'studentsMatrix' => $studentsMatrix,
            'needMatrix' => $needMatrix,
            'dashboardData' => [
                'schools' => $schoolsData,
                'stats' => [
                    'schools' => $schools->count(),
                    'libraries' => $approved,
                    'students' => 0,
                    'copies' => Book::count(),
                    'coverage' => 0,
                    'deficit' => 0,
                    'pending' => User::where('registration_status', 'pending')->count(),
                    'blocked' => 0,
                ],
            ],
        ];
    }

    public function userStatus(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $user = User::findOrFail((int) $request->input('id'));
        $action = $request->input('action');

        if (\Schema::hasColumn('users', 'status')) {
            $user->status = $action === 'block' ? 'blocked' : 'active';
        }

        if ($action === 'approve' && \Schema::hasColumn('users', 'approved_at')) {
            $user->approved_at = now();
        }

        $user->save();
        return response()->json(['ok' => true]);
    }

    public function schoolsList(Request $request): View
    {
        $this->authorizeAdmin($request);
        $schools = School::with('users')->latest()->get();
        return view('admin.schools_list', compact('schools'));
    }

    public function schoolCard(Request $request, School $school): View
    {
        $this->authorizeAdmin($request);

        $userIds = $school->users()->pluck('id');
        $submissions = FormSubmission::whereIn('user_id', $userIds)->get();

        $forms = [
            'anketa' => 'Анкета библиотеки',
            'omor' => 'Форма «Омор»',
            'report' => 'Отчётная форма',
            'materials' => 'Эҳтиёҷоти маводҳо',
        ];

        return view('admin.school_card', compact('school', 'forms', 'submissions'));
    }

    public function formView(Request $request, School $school, string $key)
    {
        $this->authorizeAdmin($request);

        $formNames = [
            'anketa' => 'Анкета библиотеки',
            'omor' => 'Форма «Омор»',
            'report' => 'Отчётная форма',
            'materials' => 'Эҳтиёҷоти маводҳо',
        ];

        abort_unless(isset($formNames[$key]), 404);

        $labels = [
            'address' => 'Суроғаи муассиса',
            'institution' => 'Номи муассиса',
            'school_number' => 'Рақами мактаб',
            'school_libraries' => 'Шумораи китобхонаҳои мактабӣ',
            'children_libraries' => 'Шумораи китобхонаҳои кӯдакона',
            'school_library_condition' => 'Ҳолати техникии бинои китобхонаи таълимӣ',
            'school_library_area' => 'Масоҳати китобхонаи баҷай, м²',
            'reading_room' => 'Қироатхона дорад (алоҳида)',
            'librarian_positions' => 'Воҳиди кории китобдорӣ',
            'library_manager_positions' => 'Мудири китобхона воҳиди корӣ',
            'librarian_staff_positions' => 'Китобдор воҳиди корӣ',
            'fiction_budget' => 'Маблағи дар соли ҷорӣ барои харидории китобҳои бадеӣ',
            'current_expenses' => 'Хароҷот дар соли ҷорӣ',
            'computers' => 'Таъминот бо компютер',
            'printers' => 'Таъминот бо принтер',
            'students_total' => 'Шумораи умумии хонандагон дар муассиса',
            'textbook_coverage' => 'Таъминот бо китобҳои дарсӣ (%)',
            'textbooks_total' => 'Теъдоди китобҳои дарсӣ',
            'fiction_books_total' => 'Теъдоди китобҳои бадеӣ',
            'librarians_total' => 'Шумораи умумии китобдор дар муассиса',
            'staff_changes_5_years' => 'Дар панҷ соли охир чанд маротиба китобдор иваз шудааст',
            'word_skill' => 'Бо барномаи Word кор карда метавонад',
            'excel_skill' => 'Бо барномаи Excel кор карда метавонад',
            'km1_skill' => 'Бо барномаи KM1 кор карда метавонад',
            'biblionik_skill' => 'Бо барномаи Библионик кор карда метавонад',
            'students_2027' => 'Шумораи хонандагон ба соли таҳсили 2027-2028',
            'stability_2027' => 'Эҳтиёҷоти соли таҳсили 2027-2028',
            'students_2027_2028' => 'Шумораи хонандагон ба соли таҳсили 2027-2028',
            'stability_2027_2028' => 'Эҳтиёҷоти соли таҳсили 2027-2028',
            'stability_2026' => 'Устойчивость 2026',
            'total_books' => 'Ҳамагӣ китобҳо',
            'excess' => 'Зиёдатӣ',
            'coverage_percent' => 'Таминот бо китобҳо (%)',
            'worn_out' => 'Фарсуда',
        ];

        // Порядок совпадает с порядком колонок в форме «Омор» у библиотекаря
        $statLabels = ['classes' => 'синфҳо', 'students' => 'хонандагон', 'girls' => 'духтарон'];

        $userIds = $school->users()->pluck('id');
        $tableMap = [
            'anketa' => ['library_profiles', 'library_reports'],
            'omor' => ['library_statistics', 'statistics'],
            'report' => ['report_rows', 'library_reports'],
            'materials' => ['library_materials'],
        ];

        $data = [];

        foreach ($tableMap[$key] ?? [] as $table) {
            $records = $this->findRecordsForSchool($table, $school, $userIds);

            foreach ($records as $record) {
                foreach ((array) $record as $field => $value) {
                    if (in_array($field, ['id', 'user_id', 'school_id', 'created_at', 'updated_at', 'deleted_at'])) continue;

                    if ($field === 'data' || $field === 'payload') {
                        $decoded = is_array($value) ? $value : (json_decode((string) $value, true) ?? []);
                        foreach ($decoded as $f => $v) {
                            if ($v === null || $v === '') continue;
                            if (!isset($data[$f])) $data[$f] = $v;
                        }
                        continue;
                    }

                    if ($value === null || $value === '') continue;
                    if (!isset($data[$field])) $data[$field] = $value;
                }
            }

            if (!empty($data)) break;
        }

        if (empty($data)) {
            $typeMap = ['anketa' => 'questionnaire', 'omor' => 'omor', 'report' => 'report'];

            $form = SchoolForm::where('school_id', $school->id)
                ->where('type', $typeMap[$key] ?? $key)
                ->first();

            if ($form) {
                $arr = is_array($form->data) ? $form->data : (json_decode($form->data, true) ?? []);
                foreach ($arr as $f => $v) {
                    if ($v === null || $v === '') continue;
                    $data[$f] = $v;
                }
            }
        }

        $sub = FormSubmission::whereIn('user_id', $userIds)
            ->where('form_key', $key)
            ->latest('submitted_at')
            ->first();

        // Собираем строки таблицы как данные (а не HTML) — одно и то же
        // наполнение затем рендерится и в веб-просмотр, и в PDF.
        $tableRows = [];
        $i = 1;

        foreach ($data as $field => $value) {
            if (is_string($value)) {
                $try = json_decode($value, true);
                if (is_array($try)) $value = $try;
            }

            if ($field === 'stats' && is_array($value)) {
                // Одна строка на класс: показатели по языкам обучения суммируются,
                // чтобы «Синфи 1» не повторялся трижды с пометками (тоҷикӣ) / (ӯзбекӣ) / (русӣ).
                foreach ($value as $grade => $langs) {
                    $totals = [];

                    foreach ((array) $langs as $vals) {
                        foreach ((array) $vals as $statKey => $statVal) {
                            if ($statVal === null || $statVal === '') continue;
                            $totals[$statKey] = ($totals[$statKey] ?? 0) + (int) $statVal;
                        }
                    }

                    $parts = [];
                    foreach ($statLabels as $statKey => $statLabel) {
                        if (empty($totals[$statKey])) continue;
                        $parts[] = $statLabel . ': ' . $totals[$statKey];
                    }

                    if (!$parts) continue;

                    $tableRows[] = [
                        'n' => $i++,
                        'label' => 'Синфи ' . $grade,
                        'value' => implode(', ', $parts),
                    ];
                }
                continue;
            }

            if (is_array($value)) $value = json_encode($value, JSON_UNESCAPED_UNICODE);

            $tableRows[] = [
                'n' => $i++,
                'label' => $labels[$field] ?? $field,
                'value' => (string) $value,
            ];
        }

        // Поля, добавленные администратором через конструктор, показываем отдельным блоком
        foreach (CustomFormField::where('form_key', $key)->orderBy('order')->get() as $customField) {
            $value = DB::table('form_values')
                ->whereIn('user_id', $userIds)
                ->where('field_id', $customField->id)
                ->value('value');

            if ($value === null || $value === '') continue;

            $tableRows[] = [
                'n' => $i++,
                'label' => $customField->label,
                'value' => (string) $value,
                'custom' => true,
            ];
        }

        $schoolLabel = trim(($school->number ? '№ ' . $school->number . ' — ' : '') . $school->name);

        $viewData = [
            'title' => $formNames[$key],
            'schoolLabel' => $schoolLabel,
            'submittedAt' => $sub?->submitted_at,
            'rows' => $tableRows,
        ];

        // ?pdf=1 — отдаём ту же таблицу как PDF-файл на скачивание
        if ($request->boolean('pdf')) {
            $fileName = Str::slug($formNames[$key] . '-' . $schoolLabel, '_') ?: 'form';

            return Pdf::loadView('admin.form_pdf', $viewData)
                ->setPaper('a4', 'portrait')
                ->download($fileName . '.pdf');
        }

        return response()->view('admin.form_pdf', $viewData + ['web' => true]);
    }
}