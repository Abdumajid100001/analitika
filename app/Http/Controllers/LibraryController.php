<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\LibraryProfile;
use App\Models\LibraryOperation;
use App\Models\LibraryStatistic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function index(Request $request, ?string $language = null): View
    {
        $profile = $request->user()->libraryProfile;
        $profileEditable = ! $profile || $profile->created_at->gt(now()->subMinutes(60));

        // Получаем конфигурацию динамических полей от админа (из таблицы schools)
        $fieldsConfig = $request->user()->school?->custom_fields_config ?? [];

        // Язык обучения для отчётной формы: выбранный в селекте, иначе язык школы.
        // Каталог предметов в «Омор» свой для каждого языка, поэтому список книг фильтруем.
        // ?lang=all — явный выбор «все языки»; иначе язык школы, а без него — таджикский
        $requested = $request->query('lang', $language ?? $request->user()->study_language ?: 'tajik');

        $reportLanguage = in_array($requested, ['tajik', 'russian', 'uzbek'], true) ? $requested : null;

        return view('librarian.layouts.app', [
            'selectedLanguage' => $language,
            'accessPending' => $request->user()->registration_status !== 'approved',
            'studentCounts' => [],
            'catalogData' => $this->catalog($reportLanguage),
            'fundData' => [],
            'showOnboarding' => $request->user()->registration_status === 'approved' && ! $request->user()->onboarding_seen,
            'libraryProfile' => $profile?->data ?? [],
            'profileEditable' => $profileEditable,
            'profileExpiresAt' => $profile?->created_at?->addMinutes(60),
            'studyLanguage' => $request->user()->study_language,
            'reportLanguage' => $reportLanguage,
            'reportBooks' => Book::when($reportLanguage, fn ($q) => $q->where('language', $reportLanguage))
                ->orderByRaw('grade = 0')
                ->orderBy('grade')
                ->orderBy('id')
                ->get(),
            'operationData' => LibraryOperation::where('user_id', $request->user()->id)->latest()->limit(100)->get()->map(fn (LibraryOperation $operation) => ['dt' => $operation->created_at->format('d.m.Y H:i'), 'act' => $operation->action, 'obj' => $operation->description])->all(),
            'statisticsData' => $request->user()->libraryStatistic?->data ?? [],
            
            // Передаем конфиг полей в вид, чтобы Blade мог их отрисовать
            'fieldsConfig' => $fieldsConfig, 
        ]);
    }

    public function storeFund(Request $request): JsonResponse
    {
        $this->ensureApproved($request);
        $data = $request->validate(['textbook_id' => ['required', 'integer', 'exists:books,id'], 'quantity' => ['nullable', 'integer', 'min:1']]);
        $book = Book::findOrFail($data['textbook_id']);
        $book->increment('quantity', $data['quantity'] ?? 1);
        return response()->json(['ok' => true, 'quantity' => $book->quantity]);
    }

    public function adjustFund(Request $request): JsonResponse
    {
        $this->ensureApproved($request);
        $data = $request->validate(['textbook_id' => ['required', 'integer', 'exists:books,id'], 'delta' => ['required', 'integer']]);
        $book = Book::findOrFail($data['textbook_id']);
        $book->update(['quantity' => max(0, $book->quantity + $data['delta'])]);
        return response()->json(['ok' => true, 'quantity' => $book->quantity]);
    }

    public function writeOff(Request $request, Book $book): JsonResponse
    {
        $this->ensureApproved($request);
        $book->update(['quantity' => max(0, $book->quantity - 1)]);
        return response()->json(['ok' => true, 'quantity' => $book->quantity]);
    }

    public function destroyFund(Request $request, Book $book): JsonResponse
    {
        $this->ensureApproved($request);
        $book->delete();
        return response()->json(['ok' => true]);
    }

    public function importFund(Request $request): JsonResponse { $this->ensureApproved($request); return response()->json(['ok' => true, 'message' => 'Импорт принят.']); }

    public function importFundCsv(Request $request): JsonResponse
    {
        $this->ensureApproved($request);
        $request->validate(['file' => ['required', 'file', 'max:5120']]);

        $rows = preg_split('/\R/u', (string) file_get_contents($request->file('file')->getRealPath()));
        $updated = 0;
        foreach (array_slice($rows, 1) as $row) {
            $columns = str_getcsv($row, ';');
            if (count($columns) < 3) $columns = str_getcsv($row);
            $title = trim((string) ($columns[0] ?? ''));
            $quantity = filter_var($columns[2] ?? null, FILTER_VALIDATE_INT);
            if ($title === '' || $quantity === false || $quantity < 1) continue;
            $book = Book::firstOrCreate(['title' => $title], ['quantity' => 0]);
            $book->increment('quantity', $quantity);
            $updated++;
        }

        if ($updated === 0) return response()->json(['message' => 'Не найдены строки для импорта. Используйте шаблон CSV.'], 422);
        $this->recordOperation($request, 'import', "Импорт фонда: обработано {$updated} позиций");

        return response()->json(['ok' => true, 'message' => "Импортировано позиций: {$updated}."]);
    }

    public function exportFund(Request $request): Response
    {
        $this->ensureApproved($request);
        $this->recordOperation($request, 'export', 'Экспорт библиотечного фонда в CSV');
        $csv = "Название;Автор;Язык;Количество\n";
        foreach (Book::all() as $book) $csv .= implode(';', [$book->title, $book->author, $book->language, $book->quantity])."\n";
        return response($csv, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="library-fund.csv"']);
    }

    public function purchaseRequest(Request $request): JsonResponse { $this->ensureApproved($request); return response()->json(['ok' => true, 'total' => 0]); }

    public function storeOperation(Request $request): JsonResponse
    {
        $this->ensureApproved($request);
        $data = $request->validate(['action' => ['required', 'in:create,edit,state,writeoff,delete,import,export,need'], 'description' => ['required', 'string', 'max:500']]);
        $this->recordOperation($request, $data['action'], $data['description']);
        return response()->json(['ok' => true]);
    }

    public function storeStatistic(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->ensureApproved($request);
        $data = $request->validate([
            'school_number' => ['nullable', 'string', 'max:100'],
            'stats' => ['required', 'array'],
            'stats.*.tajik.classes' => ['nullable', 'integer', 'min:0'],
            'stats.*.tajik.students' => ['nullable', 'integer', 'min:0'],
            'stats.*.tajik.girls' => ['nullable', 'integer', 'min:0'],
            'stats.*.uzbek.classes' => ['nullable', 'integer', 'min:0'],
            'stats.*.uzbek.students' => ['nullable', 'integer', 'min:0'],
            'stats.*.uzbek.girls' => ['nullable', 'integer', 'min:0'],
            'stats.*.russian.classes' => ['nullable', 'integer', 'min:0'],
            'stats.*.russian.students' => ['nullable', 'integer', 'min:0'],
            'stats.*.russian.girls' => ['nullable', 'integer', 'min:0'],
        ]);
        LibraryStatistic::updateOrCreate(['user_id' => $request->user()->id], ['data' => $data]);
        $this->recordOperation($request, 'edit', 'Сохранена форма «Омор» по классам и языкам обучения');

        return redirect()->route('library.index')->with('status', 'Форма «Омор» сохранена.');
    }

    /**
     * ОБНОВЛЕННЫЙ МЕТОД СОХРАНЕНИЯ ПРОФИЛЯ
     * Теперь он сохраняет базовую анкету, динамические поля от админа, Омор и Маводҳо.
     */
    public function storeProfile(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->ensureApproved($request);
        $profile = $request->user()->libraryProfile;
        
        // Проверка времени редактирования (если нужно)
        if ($profile && $profile->created_at->lte(now()->subMinutes(60))) {
             // Если вы хотите разрешать редактирование всегда, закомментируйте этот блок
             // return redirect()->route('library.index')->with('error', 'Срок для изменения анкеты истёк.');
        }

        // Берем существующие данные, чтобы не потерять их при частичном сохранении
        $profileData = $profile->data ?? [];

        // ==========================================
        // 1. Сохранение БАЗОВОЙ АНКЕТЫ (Анкета библиотеки)
        // ==========================================
        if ($request->has('institution') || $request->has('values')) {
            $rules = [
                'institution' => ['nullable', 'string', 'max:255'],
                'values' => ['nullable', 'array'],
                'values.*' => ['nullable', 'string', 'max:255'],
                'custom_labels' => ['nullable', 'array', 'max:8'],
                'custom_labels.*' => ['nullable', 'string', 'max:255'],
                'custom_values' => ['nullable', 'array', 'max:8'],
                'custom_values.*' => ['nullable', 'string', 'max:255'],
            ];
            $data = $request->validate($rules);

            if (isset($data['institution'])) {
                $profileData['institution'] = $data['institution'];
            }
            if (isset($data['values'])) {
                foreach ($data['values'] as $key => $value) {
                    $profileData[$key] = $value;
                }
            }

            // Собираем доп. поля (старая логика для совместимости)
            $custom = [];
            foreach (($data['custom_labels'] ?? []) as $i => $label) {
                $label = trim((string) $label);
                if ($label !== '') {
                    $custom[] = [
                        'label' => $label,
                        'value' => trim((string) ($data['custom_values'][$i] ?? '')),
                    ];
                }
            }
            if (!empty($custom)) {
                $profileData['custom'] = $custom;
            }
            
            // Сохраняем ответы на НОВЫЕ динамические поля (от админа через custom_fields_config)
            if ($request->has('dynamic_custom_values')) {
                $profileData['dynamic_custom_values'] = $request->input('dynamic_custom_values');
            }
        }

        // ==========================================
        // 2. Сохранение формы «ОМОР»
        // ==========================================
        if ($request->has('omor_data')) {
            $request->validate([
                'omor_data' => ['nullable', 'array'],
                'omor_data.*' => ['nullable', 'integer', 'min:0'],
                'omor_director_name' => ['nullable', 'string', 'max:255'],
                'omor_institution_number' => ['nullable', 'string', 'max:50'],
            ]);

            $profileData['omor_data'] = $request->input('omor_data');
            $profileData['omor_director_name'] = $request->input('omor_director_name');
            $profileData['omor_institution_number'] = $request->input('omor_institution_number');
        }

        // ==========================================
        // 3. Сохранение формы «МАВОДҲО»
        // ==========================================
        if ($request->has('materials')) {
            $request->validate([
                'materials' => ['nullable', 'array'],
                'materials.*' => ['nullable', 'integer', 'min:0'],
                'director_name' => ['nullable', 'string', 'max:255'],
            ]);

            $profileData['materials'] = $request->input('materials');
            $profileData['director_name'] = $request->input('director_name');
        }

        // ==========================================
        // СОХРАНЕНИЕ В БАЗУ
        // ==========================================
        LibraryProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['data' => $profileData]
        );

        // Отмечаем, что пользователь прошел онбординг
        if ($request->has('institution') || $request->has('values')) {
            $request->user()->update(['onboarding_seen' => true]);
        }

        return redirect()->back()->with('success', 'Маълумот бомуваффақият захира шуд!');
    }

    private function ensureApproved(Request $request): void
    {
        abort_unless($request->user()->registration_status === 'approved', 403, 'Заявка ещё ожидает одобрения администратора.');
    }

    private function recordOperation(Request $request, string $action, string $description): void
    {
        LibraryOperation::create(['user_id' => $request->user()->id, 'action' => $action, 'description' => $description]);
    }

    private function catalog(?string $language): array
    {
        return Book::when($language, fn ($query) => $query->where('language', $language))->get()->map(fn (Book $book) => [
            'id' => $book->id, 't' => $book->title, 'a' => $book->author ?? '', 'g' => 1,
            's' => '', 'lang' => $book->language ?? '', 'y' => now()->year, 'norm' => 1,
        ])->all();
    }

    public function importApply(Request $request)
    {
        // Импорт правит общий каталог книг — только для одобренных пользователей
        $this->ensureApproved($request);

        $rows = $request->input('rows', []);

        $hasQty  = \Schema::hasColumn('books', 'quantity');
        $hasCond = \Schema::hasColumn('books', 'condition');

        $done = 0;
        foreach ($rows as $r) {
            $title = trim($r['title'] ?? '');
            if ($title === '') continue;

            $grade  = $r['grade'] ?? null;
            $change = (int) ($r['change'] ?? 0);
            $cond   = trim($r['condition'] ?? '');

            $book = \App\Models\Book::where('title', $title)->where('grade', $grade)->first();
            if (!$book) {
                $book = new \App\Models\Book();
                $book->title = $title;
                $book->grade = $grade;
                if ($hasQty) $book->quantity = 0;
            }

            if ($hasQty)  $book->quantity = max(0, (int) $book->quantity + $change);
            if ($hasCond && $cond !== '') $book->condition = $cond;
            $book->save();
            $done++;
        }

        return response()->json(['ok' => true, 'count' => $done]);
    }
}