<?php

use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function omorStats(int $grade = 5, array $row = ['classes' => 2, 'students' => 47, 'girls' => 23]): array
{
    $stats = [];
    foreach (range(1, 11) as $g) {
        foreach (['tajik', 'uzbek', 'russian'] as $l) {
            $stats[$g][$l] = ['classes' => 0, 'students' => 0, 'girls' => 0];
        }
    }
    $stats[$grade]['tajik'] = $row;

    return $stats;
}

function schoolWithLibrarian(): array
{
    $school = School::create(['number' => '5', 'name' => '№ 5', 'status' => 'active']);

    $librarian = User::factory()->create([
        'role' => 'librarian',
        'registration_status' => 'approved',
        'school_id' => $school->id,
        'study_language' => 'tajik',
    ]);

    $admin = User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);

    return [$school, $librarian, $admin];
}

test('сохранённый библиотекарем «Омор» виден администратору', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    $this->actingAs($librarian)
        ->post(route('library.statistics.store'), [
            'school_number' => '5',
            'stats' => omorStats(),
        ])
        ->assertSessionHasNoErrors();

    expect(DB::table('library_statistics')->where('user_id', $librarian->id)->count())->toBe(1);

    $this->actingAs($admin)
        ->get(route('admin.form-view', [$school->id, 'omor']))
        ->assertOk()
        ->assertSee('47', false)
        ->assertSee('23', false)
        ->assertDontSee('Данные формы не найдены', false);
});

test('отправленная библиотекарем форма отмечается у администратора', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    $this->actingAs($librarian)
        ->post(route('library.statistics.store'), ['school_number' => '5', 'stats' => omorStats()]);

    $this->actingAs($librarian)
        ->post(route('library.send'), ['forms' => ['omor']])
        ->assertSessionHasNoErrors();

    expect(DB::table('form_submissions')
        ->where('user_id', $librarian->id)
        ->where('form_key', 'omor')
        ->exists())->toBeTrue();

    // Панель администратора должна показать факт отправки
    $this->actingAs($admin)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Отправленные формы', false)
        ->assertSee('Отправлена', false)
        ->assertSee($librarian->email, false);
});

test('неотправленная форма помечена как «не отправлена»', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    $this->actingAs($admin)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Не отправлена', false);
});

test('повторная отправка не создаёт дубль', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    foreach ([1, 2] as $_) {
        $this->actingAs($librarian)->post(route('library.send'), ['forms' => ['omor']]);
    }

    expect(DB::table('form_submissions')
        ->where('user_id', $librarian->id)->where('form_key', 'omor')->count())->toBe(1);
});

test('отправка без выбранных форм возвращает ошибку', function () {
    [$school, $librarian] = schoolWithLibrarian();

    $this->actingAs($librarian)->post(route('library.send'), ['forms' => []]);

    expect(DB::table('form_submissions')->count())->toBe(0)
        ->and(session('error'))->not->toBeNull();
});

test('отчётная форма библиотекаря видна администратору', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    $this->actingAs($librarian)->post(route('library.report.store'), [
        'report' => [
            1 => ['subject' => 'Забони тоҷикӣ с. 5', 'students_2026' => '47', 'total_books' => '31'],
        ],
    ]);

    expect(DB::table('report_rows')->where('user_id', $librarian->id)->count())->toBe(1);

    $this->actingAs($admin)
        ->get(route('admin.form-view', [$school->id, 'report']))
        ->assertOk()
        ->assertSee('Забони тоҷикӣ с. 5', false)
        ->assertDontSee('Данные формы не найдены', false);
});

test('форма «Эҳтиёҷоти маводҳо» библиотекаря видна администратору', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    $this->actingAs($librarian)->post(route('library.materials.store'), [
        'school_number' => '5',
        'director' => 'Раҳимов А.',
        'materials' => [1 => ['name' => 'Дафтарчаи аъзогии китобхона', 'quantity' => '120']],
    ]);

    expect(DB::table('library_materials')->where('user_id', $librarian->id)->count())->toBe(1);

    $this->actingAs($admin)
        ->get(route('admin.form-view', [$school->id, 'materials']))
        ->assertOk()
        ->assertSee('Дафтарчаи аъзогии китобхона', false)
        ->assertDontSee('Данные формы не найдены', false);
});

test('анкета библиотеки видна администратору', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    $this->actingAs($librarian)->post(route('library.profile.store'), [
        'institution' => 'МТМУ № 5',
        'values' => ['address' => 'ш. Хуҷанд, к. Ленин 12', 'students_total' => '640'],
    ]);

    $this->actingAs($admin)
        ->get(route('admin.form-view', [$school->id, 'anketa']))
        ->assertOk()
        ->assertSee('ш. Хуҷанд, к. Ленин 12', false)
        ->assertDontSee('Данные формы не найдены', false);
});

test('в выгрузке «Омор» класс печатается один раз, без языков', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    // Класс 5 заполнен на всех трёх языках обучения
    $stats = omorStats();
    $stats[5]['tajik']   = ['classes' => 2, 'students' => 40, 'girls' => 20];
    $stats[5]['uzbek']   = ['classes' => 1, 'students' => 25, 'girls' => 10];
    $stats[5]['russian'] = ['classes' => 1, 'students' => 15, 'girls' => 5];

    $this->actingAs($librarian)
        ->post(route('library.statistics.store'), ['school_number' => '5', 'stats' => $stats]);

    $html = $this->actingAs($admin)
        ->get(route('admin.form-view', [$school->id, 'omor']))
        ->assertOk()
        ->getContent();

    // Языки обучения в подписях больше не печатаются
    expect($html)->not->toContain('тоҷикӣ')
        ->and($html)->not->toContain('ӯзбекӣ')
        ->and($html)->not->toContain('русӣ');

    // «Синфи 5» встречается ровно один раз, а показатели просуммированы
    expect(substr_count($html, 'Синфи 5'))->toBe(1);
    expect($html)->toContain('синфҳо: 4')
        ->and($html)->toContain('хонандагон: 80')
        ->and($html)->toContain('духтарон: 35');
});

test('в выгрузке нет непереведённых ключей вида admin.*', function () {
    [$school, $librarian, $admin] = schoolWithLibrarian();

    $this->actingAs($librarian)
        ->post(route('library.statistics.store'), ['school_number' => '5', 'stats' => omorStats()]);

    foreach (['', '?pdf=1'] as $suffix) {
        $response = $this->actingAs($admin)
            ->get(route('admin.form-view', [$school->id, 'omor']) . $suffix)
            ->assertOk();

        expect($response->getContent())->not->toContain('admin.');
    }
});
