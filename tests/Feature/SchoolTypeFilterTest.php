<?php

use App\Models\{Book, School, User};

function filterAdmin(): User
{
    return User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);
}

/** Вырезает разметку сводного отчёта. */
function newform(string $html): string
{
    $from = strpos($html, 'id="page-newform"');

    return substr($html, $from, strpos($html, '<section', $from + 10) - $from);
}

/** Подписи колонок школ в сводном отчёте. */
function schoolCols(string $reportHtml): array
{
    preg_match_all('#background: \#ffff00;[^>]*>\s*([^<\s][^<]*?)\s*</td>#u', $reportHtml, $m);

    return $m[1];
}

function seedTypes(): void
{
    foreach ([['1', 'tajik'], ['2', 'tajik'], ['10', 'russian'], ['14', 'russian'], ['77', 'uzbek']] as [$n, $l]) {
        School::create(['number' => $n, 'name' => "№ {$n}", 'language' => $l, 'status' => 'active']);
    }

    foreach (['tajik' => 'Алифбо тоҷикӣ', 'russian' => 'Русский язык 1 класс', 'uzbek' => 'Ona tili 1-sinf'] as $l => $t) {
        Book::create(['grade' => 1, 'title' => $t, 'language' => $l]);
    }
}

test('в сводном отчёте есть селект «Тип школ» с тремя типами', function () {
    seedTypes();

    $html = $this->actingAs(filterAdmin())->get(route('admin.index'))->assertOk()->getContent();

    preg_match('#<span>Тип школ</span>.*?</select>#su', $html, $select);
    preg_match_all('#>([^<>]+)</option>#u', $select[0] ?? '', $options);

    expect(array_map('trim', $options[1]))->toBe(['Таджикский', 'Русский', 'Узбекский', 'Все школы']);
});

test('выбор типа оставляет в отчёте только школы этого типа', function () {
    seedTypes();
    $admin = filterAdmin();

    $cols = fn (string $type) => schoolCols(newform(
        $this->actingAs($admin)->get(route('admin.textbooks.language', $type))->assertOk()->getContent()
    ));

    expect($cols('tajik'))->toBe(['1', '2'])
        ->and($cols('russian'))->toBe(['10', '14'])
        ->and($cols('uzbek'))->toBe(['77'])
        ->and($cols('all'))->toBe(['1', '2', '10', '14', '77']);
});

test('вместе со школами меняется и набор предметов', function () {
    seedTypes();
    $admin = filterAdmin();

    $report = fn (string $type) => newform(
        $this->actingAs($admin)->get(route('admin.textbooks.language', $type))->assertOk()->getContent()
    );

    expect($report('tajik'))->toContain('Алифбо тоҷикӣ')
        ->and($report('tajik'))->not->toContain('Ona tili 1-sinf');

    expect($report('russian'))->toContain('Русский язык 1 класс')
        ->and($report('russian'))->not->toContain('Алифбо тоҷикӣ');

    expect($report('uzbek'))->toContain('Ona tili 1-sinf')
        ->and($report('uzbek'))->not->toContain('Русский язык 1 класс');
});

test('подзаголовок показывает выбранный тип и счётчики', function () {
    seedTypes();
    $admin = filterAdmin();

    $head = function (string $type) use ($admin) {
        preg_match('#<p>\s*(.*?)\s*</p>#su', newform(
            $this->actingAs($admin)->get(route('admin.textbooks.language', $type))->assertOk()->getContent()
        ), $m);

        return preg_replace('/\s+/u', ' ', $m[1] ?? '');
    };

    expect($head('russian'))->toBe('Русский тип · школ: 2 · предметов: 1')
        ->and($head('all'))->toBe('Все школы · школ: 5 · предметов: 3');
});

test('по умолчанию открывается таджикский тип', function () {
    seedTypes();

    $report = newform($this->actingAs(filterAdmin())->get(route('admin.index'))->assertOk()->getContent());

    expect(schoolCols($report))->toBe(['1', '2'])
        ->and($report)->toContain('Алифбо тоҷикӣ');
});

test('отдельной страницы типов школ больше нет', function () {
    $html = $this->actingAs(filterAdmin())->get(route('admin.index'))->assertOk()->getContent();

    expect($html)->not->toContain('page-schooltypes')
        ->and($html)->not->toContain('data-nav="schooltypes"')
        ->and($html)->not->toContain('type-chip');
});

/* ─────────── Состав из сидера ─────────── */

test('сидер расставляет языки школ по спискам района', function () {
    $this->seed(\Database\Seeders\SchoolsSeeder::class);

    $of = fn (string $language) => School::where('language', $language)->pluck('number')->all();

    expect($of('russian'))->toEqualCanonicalizing([
        '10', '14', '15', '18', '19', '24', '26', '28', '33', '50', '58', '76',
        'Амид', 'Нур', 'Дурахшан', 'Сафина', 'Хист',
    ]);

    expect($of('uzbek'))->toEqualCanonicalizing([
        '3', '6', '7', '43', '46', '48', '51', '52', '53', '56', '57', '59',
        '60', '63', '64', '65', '66', '67', '68', '69', '70', '72', '74', '75',
        '77', '78', '79', '81', '82',
    ]);

    // Всё остальное — таджикские
    expect(School::count())->toBe(93)
        ->and(School::where('language', 'tajik')->count())->toBe(47);

    // Школа не может попасть в два типа сразу
    expect(array_intersect($of('russian'), $of('uzbek')))->toBeEmpty();
});

test('язык библиотекаря совпадает с языком его школы', function () {
    $this->seed(\Database\Seeders\SchoolsSeeder::class);

    $mismatched = User::where('role', 'librarian')
        ->join('schools', 'schools.id', '=', 'users.school_id')
        ->whereColumn('users.study_language', '!=', 'schools.language')
        ->count();

    expect($mismatched)->toBe(0);
});
