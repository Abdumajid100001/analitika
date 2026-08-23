<?php

use App\Models\{Book, School, User};

function adminUser(): User
{
    return User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);
}

/* ─────────── CRUD учебников ─────────── */

test('администратор изменяет учебник', function () {
    $book = Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);

    $this->actingAs(adminUser())
        ->patch(route('admin.books.update', $book), [
            'title' => 'Математика с. 6',
            'grade' => 6,
            'language' => 'russian',
        ])
        ->assertRedirect();

    $book->refresh();

    expect($book->title)->toBe('Математика с. 6')
        ->and($book->grade)->toBe(6)
        ->and($book->language)->toBe('russian');
});

test('администратор удаляет учебник', function () {
    $book = Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);

    $this->actingAs(adminUser())
        ->delete(route('admin.books.destroy', $book))
        ->assertRedirect();

    expect(Book::count())->toBe(0);
});

test('изменение учебника проверяет язык', function () {
    $book = Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);

    $this->actingAs(adminUser())
        ->patch(route('admin.books.update', $book), ['title' => 'X', 'language' => 'french'])
        ->assertSessionHasErrors('language');

    expect($book->fresh()->title)->toBe('Математика с. 5');
});

test('библиотекарь не может править каталог', function () {
    $book = Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved']);

    $this->actingAs($librarian)
        ->patch(route('admin.books.update', $book), ['title' => 'X', 'language' => 'uzbek'])
        ->assertForbidden();

    $this->actingAs($librarian)
        ->delete(route('admin.books.destroy', $book))
        ->assertForbidden();

    expect(Book::count())->toBe(1)
        ->and($book->fresh()->title)->toBe('Математика с. 5');
});

test('в каталоге админа есть поля правки и удаления', function () {
    $book = Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);

    $html = $this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'tajik'))->assertOk()->getContent();

    expect($html)->toContain(route('admin.books.update', $book))
        ->and($html)->toContain(route('admin.books.destroy', $book))
        ->and($html)->toContain('name="title"');
});

/* ─────────── Выбор языка ─────────── */

test('в сводном отчёте есть выбор из трёх типов школ', function () {
    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();

    foreach (['tajik', 'russian', 'uzbek'] as $code) {
        expect($html)->toContain(route('admin.textbooks.language', $code) . '#newform');
    }

    expect($html)->toContain('Тип школ')
        ->and($html)->toContain('Таджикский')
        ->and($html)->toContain('Русский')
        ->and($html)->toContain('Узбекский');
});

/** Вырезает разметку отчётной формы: на других страницах кабинета
 *  (например «Импорт и экспорт») каталог намеренно не фильтруется. */
function reportSection(string $html): string
{
    $from = strpos($html, 'id="page-report"');
    $to = strpos($html, '<section', $from + 10);

    return substr($html, $from, $to ? $to - $from : null);
}

test('библиотекарь видит только предметы своего языка обучения', function () {
    $school = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    $librarian = User::factory()->create([
        'role' => 'librarian', 'registration_status' => 'approved',
        'school_id' => $school->id, 'study_language' => 'tajik',
    ]);

    Book::create(['grade' => 1, 'title' => 'Алифбо тоҷикӣ', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Русский язык 1 класс', 'language' => 'russian']);
    Book::create(['grade' => 1, 'title' => 'Ona tili 1-sinf', 'language' => 'uzbek']);

    $get = fn (string $q = '') => reportSection(
        $this->actingAs($librarian)->get(route('library.index') . $q)->assertOk()->getContent()
    );

    // По умолчанию — язык обучения школы
    expect($get())->toContain('Алифбо тоҷикӣ')
        ->and($get())->not->toContain('Ona tili 1-sinf')
        ->and($get())->not->toContain('Русский язык 1 класс');

    // Переключение селектом
    expect($get('?lang=uzbek'))->toContain('Ona tili 1-sinf')
        ->and($get('?lang=uzbek'))->not->toContain('Алифбо тоҷикӣ');

    expect($get('?lang=russian'))->toContain('Русский язык 1 класс')
        ->and($get('?lang=russian'))->not->toContain('Алифбо тоҷикӣ');

    // «Ҳама забонҳо» — все три
    expect($get('?lang=all'))->toContain('Алифбо тоҷикӣ')
        ->and($get('?lang=all'))->toContain('Ona tili 1-sinf')
        ->and($get('?lang=all'))->toContain('Русский язык 1 класс');
});

test('библиотекарь видит учебник, добавленный администратором', function () {
    $school = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    $librarian = User::factory()->create([
        'role' => 'librarian', 'registration_status' => 'approved',
        'school_id' => $school->id, 'study_language' => 'tajik',
    ]);

    $this->actingAs(adminUser())->post(route('admin.books.store'), [
        'title' => 'Информатика с. 9', 'grade' => 9, 'language' => 'tajik',
    ])->assertRedirect();

    expect(reportSection($this->actingAs($librarian)->get(route('library.index'))->getContent()))
        ->toContain('Информатика с. 9');

    // Правка админа тоже доходит
    $book = Book::firstOrFail();
    $this->actingAs(adminUser())->patch(route('admin.books.update', $book), [
        'title' => 'Информатика с. 9 (нав)', 'grade' => 9, 'language' => 'tajik',
    ])->assertRedirect();

    expect(reportSection($this->actingAs($librarian)->get(route('library.index'))->getContent()))
        ->toContain('Информатика с. 9 (нав)');
});

test('в отчётной форме библиотекаря есть селект языка', function () {
    $school = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    $librarian = User::factory()->create([
        'role' => 'librarian', 'registration_status' => 'approved',
        'school_id' => $school->id, 'study_language' => 'tajik',
    ]);

    $html = $this->actingAs($librarian)->get(route('library.index'))->assertOk()->getContent();

    expect($html)->toContain('lang-pick')
        ->and($html)->toContain('?lang=tajik')
        ->and($html)->toContain('?lang=russian')
        ->and($html)->toContain('?lang=uzbek');
});

test('смена языка не уводит со страницы сводного отчёта', function () {
    Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);

    $html = $this->actingAs(adminUser())->get(route('admin.textbooks.language', 'tajik'))
        ->assertOk()->getContent();

    // Активный раздел определяет #хеш в JS, сервер всегда отдаёт «Пользователи»
    expect(substr_count($html, '<section class="page active"'))->toBe(1)
        ->and($html)->toContain('<section class="page active" id="page-users"');

    // Селект сводного отчёта возвращает на сводный отчёт, каталог — на каталог
    expect($html)->toContain(route('admin.textbooks.language', 'russian') . '#newform')
        ->and($html)->toContain(route('admin.textbooks.language', 'russian') . '#books')
        ->and($html)->toContain(route('admin.textbooks.language', 'all') . '#books');
});

test('каждая ссылка выбора языка несёт свой раздел', function () {
    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();

    foreach (['tajik', 'russian', 'uzbek'] as $code) {
        $url = route('admin.textbooks.language', $code);

        // и в сводном отчёте, и в каталоге
        expect($html)->toContain($url . '#newform')
            ->and($html)->toContain($url . '#books');
    }

    // Голых ссылок без раздела остаться не должно
    expect(preg_match('#textbooks/[a-z]+"#', $html))->toBe(0);
});

/* ─────────── Порядок классов ─────────── */

test('каталог админа идёт по классам по возрастанию', function () {
    // Создаём вперемешку, чтобы порядок не совпал с порядком вставки
    foreach ([11, 1, 0, 7, 3] as $grade) {
        Book::create(['grade' => $grade, 'title' => "Предмет {$grade}", 'language' => 'tajik']);
    }

    $html = $this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'tajik'))->assertOk()->getContent();

    $at = fn (int $grade) => strpos($html, "Предмет {$grade}");

    // Классы 1..11 по возрастанию
    expect($at(1))->toBeLessThan($at(3))
        ->and($at(3))->toBeLessThan($at(7))
        ->and($at(7))->toBeLessThan($at(11));

    // Учебные материалы (без класса) — последними, а не в начале
    expect($at(11))->toBeLessThan($at(0));
});

test('отчётная форма библиотекаря идёт по классам по возрастанию', function () {
    $school = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    $librarian = User::factory()->create([
        'role' => 'librarian', 'registration_status' => 'approved',
        'school_id' => $school->id, 'study_language' => 'tajik',
    ]);

    foreach ([11, 1, 0, 5] as $grade) {
        Book::create(['grade' => $grade, 'title' => "Предмет {$grade}", 'language' => 'tajik']);
    }

    $html = reportSection($this->actingAs($librarian)->get(route('library.index'))->getContent());
    $at = fn (int $grade) => strpos($html, "Предмет {$grade}");

    expect($at(1))->toBeLessThan($at(5))
        ->and($at(5))->toBeLessThan($at(11))
        ->and($at(11))->toBeLessThan($at(0));
});

test('первым предметом идёт первый класс, а не учебные материалы', function () {
    Book::create(['grade' => 0, 'title' => 'Журнали синфи 1–4', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    $html = $this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'tajik'))->assertOk()->getContent();

    expect(strpos($html, 'Алифбо с. 1'))->toBeLessThan(strpos($html, 'Журнали синфи 1–4'));
});

/* ─────────── Раздел после смены языка ─────────── */

test('загрузка панели не сбрасывает раздел из хеша', function () {
    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();

    // Раздел выбирает navFromHash, безусловного перехода на «Пользователей» быть не должно
    expect($html)->toContain("document.addEventListener('DOMContentLoaded', navFromHash)")
        ->and($html)->not->toContain("DOMContentLoaded', () => navTo('users')");
});

test('селект языка библиотекаря возвращает на отчётную форму', function () {
    $school = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    $librarian = User::factory()->create([
        'role' => 'librarian', 'registration_status' => 'approved',
        'school_id' => $school->id, 'study_language' => 'tajik',
    ]);

    $html = $this->actingAs($librarian)->get(route('library.index'))->assertOk()->getContent();

    foreach (['tajik', 'russian', 'uzbek', 'all'] as $code) {
        expect($html)->toContain("?lang={$code}#report");
    }
});

/* ─────────── Порядок школ в сводном отчёте ─────────── */

/** Возвращает подписи колонок школ в том порядке, в каком они выводятся. */
function schoolColumns(string $html): array
{
    preg_match_all('#background: \#ffff00;[^>]*>\s*([^<\s][^<]*?)\s*</td>#u', $html, $m);

    return $m[1];
}

test('колонки школ идут по возрастанию номера', function () {
    // Создаём вразнобой — порядок не должен зависеть от вставки
    foreach (['Хист', 'МХБ', 'Литсей-1', 'Гимназия-2', 'Гимназия-1', '84', '10', '9', '2', '1'] as $n) {
        School::create(['number' => $n, 'name' => "Школа {$n}", 'status' => 'active']);
    }

    $columns = schoolColumns($this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent());

    expect($columns)->toBe([
        '1', '2', '9', '10', '84',          // числовые по значению, а не как строки
        'Гимназия-1', 'Гимназия-2', 'Литсей-1', 'МХБ', 'Хист',   // именованные — после
    ]);
});

test('значение остаётся в колонке своей школы после сортировки', function () {
    $nine = School::create(['number' => '9', 'name' => '№ 9', 'status' => 'active']);
    $one = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();

    // Ячейки адресуются id школы: колонка «1» идёт первой,
    // но её input по-прежнему несёт id именно этой школы
    $posOne = strpos($html, "[schools][{$one->id}]");
    $posNine = strpos($html, "[schools][{$nine->id}]");

    expect($posOne)->not->toBeFalse()
        ->and($posNine)->not->toBeFalse()
        ->and($posOne)->toBeLessThan($posNine);
});

test('сортировка школ не ломает индексацию коллекции', function () {
    foreach (['Хист', '5', '1'] as $n) {
        School::create(['number' => $n, 'name' => "Школа {$n}", 'status' => 'active']);
    }
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    // При сломанной индексации ($mySchools[$s]) шаблон упал бы на undefined index
    $this->actingAs(adminUser())->get(route('admin.index'))->assertOk();
    $this->actingAs(adminUser())->get(route('admin.textbooks.language', 'tajik'))->assertOk();
});

/* ─────────── Сводный отчёт — по одному языку ─────────── */

test('сводный отчёт не смешивает языки', function () {
    Book::create(['grade' => 1, 'title' => 'Математика с. 1', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Математика с. 1', 'language' => 'russian']);
    Book::create(['grade' => 1, 'title' => 'Математика с. 1', 'language' => 'uzbek']);
    Book::create(['grade' => 1, 'title' => 'Только узбекский', 'language' => 'uzbek']);

    // Без языка в URL отчёт всё равно строится по одному (таджикскому)
    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();
    $report = substr($html, strpos($html, 'id="page-newform"'));
    $report = substr($report, 0, strpos($report, '<section') ?: null);

    expect(substr_count($report, 'Математика с. 1'))->toBe(1)
        ->and($report)->not->toContain('Только узбекский');

    // При выборе узбекского — его список
    $html = $this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'uzbek'))->assertOk()->getContent();
    $report = substr($html, strpos($html, 'id="page-newform"'));
    $report = substr($report, 0, strpos($report, '<section') ?: null);

    expect($report)->toContain('Только узбекский')
        ->and(substr_count($report, 'Математика с. 1'))->toBe(1);
});

test('по умолчанию сводный отчёт открывается на таджикском', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Ona tili 1-sinf', 'language' => 'uzbek']);

    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();
    $report = substr($html, strpos($html, 'id="page-newform"'));
    $report = substr($report, 0, strpos($report, '<section') ?: null);

    expect($report)->toContain('Алифбо с. 1')
        ->and($report)->not->toContain('Ona tili 1-sinf');
});

test('каталог учебников по-прежнему показывает все языки сразу', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Ona tili 1-sinf', 'language' => 'uzbek']);

    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();
    $catalog = substr($html, strpos($html, 'id="page-books"'));
    $catalog = substr($catalog, 0, strpos($catalog, '<section') ?: null);

    // В каталоге есть колонка языка, поэтому смешение там уместно
    expect($catalog)->toContain('Алифбо с. 1')
        ->and($catalog)->toContain('Ona tili 1-sinf');
});

test('учебные материалы заведены для всех трёх языков', function () {
    $this->seed(\Database\Seeders\BooksTableSeeder::class);

    foreach (['tajik', 'russian', 'uzbek'] as $language) {
        $materials = Book::where('language', $language)->where('grade', 0)->pluck('title');

        expect($materials)->toHaveCount(8, "нет блока материалов у: {$language}");

        // Общешкольные позиции одинаковы во всех каталогах
        foreach (['Рӯзномаи хонанда', 'Журнали синфи 1–4', 'Журнали синфи 5–11',
                  'Машқи хат математика с. 1', 'Машқи хат забон с. 1'] as $title) {
            expect($materials)->toContain($title);
        }
    }

    // Классы 1..11 остаются такими, как в «Омор»: у каждого языка свой набор
    expect(Book::where('language', 'tajik')->count())->toBe(176)
        ->and(Book::where('language', 'russian')->count())->toBe(130)
        ->and(Book::where('language', 'uzbek')->count())->toBe(129);
});

test('повторный запуск сидера не плодит дублей', function () {
    $this->seed(\Database\Seeders\BooksTableSeeder::class);
    $first = Book::count();

    $this->seed(\Database\Seeders\BooksTableSeeder::class);

    expect(Book::count())->toBe($first);
});

/* ─────────── Режим «Все книги» ─────────── */

/** Число строк предметов в сводном отчёте. */
function newformCatalog(): array
{
    $m = new ReflectionMethod(\App\Http\Controllers\AdminController::class, 'templateData');
    $m->setAccessible(true);

    return $m->invoke(new \App\Http\Controllers\AdminController(), 'all')['reportCatalog'];
}

/** Вырезает разметку сводного отчёта. */
function newformSection(string $html): string
{
    $from = strpos($html, 'id="page-newform"');
    $rest = substr($html, $from);

    return substr($rest, 0, strpos($rest, '<section') ?: null);
}

test('в режиме «Все книги» предмет не повторяется', function () {
    foreach (['tajik', 'russian', 'uzbek'] as $language) {
        Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => $language]);
    }
    Book::create(['grade' => 1, 'title' => 'Русский язык 1 класс', 'language' => 'russian']);

    $report = newformSection($this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'all'))->assertOk()->getContent());

    // Один предмет — одна строка, хотя он есть в трёх каталогах
    expect(substr_count($report, 'Алифбо с. 1'))->toBe(1)
        ->and(substr_count($report, 'Русский язык 1 класс'))->toBe(1);
});

test('у объединённой строки перечислены все её языки', function () {
    foreach (['tajik', 'uzbek'] as $language) {
        Book::create(['grade' => 1, 'title' => 'Математика с. 1', 'language' => $language]);
    }
    Book::create(['grade' => 1, 'title' => 'Только русский', 'language' => 'russian']);

    $report = newformSection($this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'all'))->assertOk()->getContent());

    expect($report)->toContain('Таджикский, Узбекский')   // предмет из двух каталогов
        ->and($report)->toContain('· Русский');           // предмет только из одного

    // При выбранном одном языке подписи не нужны
    $single = newformSection($this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'tajik'))->assertOk()->getContent());

    expect($single)->not->toContain('· Таджикский');
});

test('различающиеся названия остаются отдельными строками', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Алифбо', 'language' => 'tajik']);

    $report = newformSection($this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'all'))->assertOk()->getContent());

    // «Алифбо» и «Алифбо с. 1» — разные позиции, склеивать их нельзя
    expect($report)->toContain('Алифбо с. 1')
        ->and(collect(newformCatalog())->pluck('t')->all())->toBe(['Алифбо с. 1', 'Алифбо']);
});

test('в режиме одного языка список остаётся как в «Омор»', function () {
    // Учебник на несколько классов перечислен в каждом из них — это не дубль
    Book::create(['grade' => 10, 'title' => 'Асосҳои интихоби касб с. 10–11', 'language' => 'tajik']);
    Book::create(['grade' => 11, 'title' => 'Асосҳои интихоби касб с. 10–11', 'language' => 'tajik']);

    $report = newformSection($this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'tajik'))->assertOk()->getContent());

    expect(substr_count($report, 'Асосҳои интихоби касб с. 10–11'))->toBe(2);
});

test('кнопка «Все книги» есть и в отчёте, и в каталоге', function () {
    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();

    expect($html)->toContain(route('admin.textbooks.language', 'all') . '#newform')
        ->and($html)->toContain(route('admin.textbooks.language', 'all') . '#books')
        ->and($html)->toContain('Все книги');
});

test('по умолчанию «Все книги» не выбраны', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Ona tili 1-sinf', 'language' => 'uzbek']);

    $report = newformSection($this->actingAs(adminUser())
        ->get(route('admin.index'))->assertOk()->getContent());

    expect($report)->toContain('Алифбо с. 1')
        ->and($report)->not->toContain('Ona tili 1-sinf');
});

/* ─────────── Оформление каталога ─────────── */

test('карточки имеют внутренний отступ', function () {
    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();

    // Без этого правила поля формы прижимались к краю карточки
    expect($html)->toContain('.card-b { padding: 18px }');
});

test('каталог даёт поиск, счётчик и действия в строку', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    $html = $this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'tajik'))->assertOk()->getContent();

    expect($html)->toContain('id="bookFind"')      // поиск по каталогу
        ->and($html)->toContain('count-pill')      // счётчик позиций
        ->and($html)->toContain('row-acts')        // кнопки в строку, а не столбиком
        ->and($html)->toContain('books-scroll');   // залипающая шапка таблицы
});

test('режим «все книги» открывается без ошибок', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    // selectedLanguage = 'all' не должен попадать в справочник названий языков
    $html = $this->actingAs(adminUser())
        ->get(route('admin.textbooks.language', 'all'))->assertOk()->getContent();

    expect($html)->toContain('Добавить учебник')
        ->and($html)->toContain('все языки');
});

test('в меню один пункт «Добавить учебник» вместо трёх языков', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();
    $nav = substr($html, strpos($html, '<nav class="s-nav">'));
    $nav = substr($nav, 0, strpos($nav, '</nav>'));

    expect($nav)->toContain('Добавить учебник')
        ->and($nav)->toContain('data-nav="books"');

    // Отдельных пунктов на каждый язык в меню больше нет
    foreach (['tajik', 'russian', 'uzbek'] as $code) {
        expect($nav)->not->toContain(route('admin.textbooks.language', $code));
    }
});

test('переключатель языка остался на самой странице', function () {
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    $html = $this->actingAs(adminUser())->get(route('admin.index'))->assertOk()->getContent();
    $page = substr($html, strpos($html, 'id="page-books"'));
    $page = substr($page, 0, strpos($page, '<section') ?: null);

    foreach (['all', 'tajik', 'russian', 'uzbek'] as $code) {
        expect($page)->toContain(route('admin.textbooks.language', $code) . '#books');
    }
});
