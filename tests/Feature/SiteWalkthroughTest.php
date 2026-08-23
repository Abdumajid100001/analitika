<?php

use App\Models\{Book, CustomFormField, School, User};
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Сквозная проверка сайта: доступность страниц обеих ролей и обмен данными
| библиотекарь → админ и админ → библиотекарь.
|--------------------------------------------------------------------------
*/

function makeSchool(string $number = '1'): School
{
    return School::create(['number' => $number, 'name' => "№ {$number}", 'status' => 'active']);
}

function makeAdmin(): User
{
    return User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);
}

function makeLibrarian(School $school, string $language = 'tajik'): User
{
    return User::factory()->create([
        'role' => 'librarian',
        'registration_status' => 'approved',
        'school_id' => $school->id,
        'study_language' => $language,
    ]);
}

function omorPayload(int $grade, array $row): array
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

/* ══════════ 1. Доступность страниц ══════════ */

test('публичные страницы открываются', function () {
    foreach (['/', '/login', '/forgot-password'] as $url) {
        $this->get($url)->assertOk();
    }

    // Отдельной страницы регистрации нет — форма живёт на странице входа
    $this->get('/register')->assertRedirect('/login?register=1');
});

test('страницы администратора открываются', function () {
    makeSchool();
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);
    CustomFormField::create(['label' => 'Шумораи ноутбукҳо', 'type' => 'number', 'order' => 1]);
    $admin = makeAdmin();

    $pages = [
        '/admin',
        '/admin/textbooks/tajik',
        '/admin/textbooks/russian',
        '/admin/textbooks/uzbek',
        '/admin/textbooks/all',
        '/admin/purchase-requests',
    ];

    foreach ($pages as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});

test('страницы библиотекаря открываются', function () {
    $school = makeSchool();
    $librarian = makeLibrarian($school);
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    foreach (['/library', '/library?lang=russian', '/library?lang=all', '/profile'] as $url) {
        $this->actingAs($librarian)->get($url)->assertOk();
    }
});

test('гость не попадает в кабинеты', function () {
    foreach (['/admin', '/library', '/profile'] as $url) {
        $this->get($url)->assertRedirect('/login');
    }
});

test('библиотекарь не попадает в админку', function () {
    $librarian = makeLibrarian(makeSchool());

    $this->actingAs($librarian)->get('/admin')->assertForbidden();
    $this->actingAs($librarian)->get('/admin/textbooks/tajik')->assertForbidden();
});

test('после входа роли разводятся по своим кабинетам', function () {
    $school = makeSchool();

    $admin = makeAdmin();
    $admin->forceFill(['password' => bcrypt('secret-pass')])->save();
    $this->post('/login', ['email' => $admin->email, 'password' => 'secret-pass'])
        ->assertRedirect(route('admin.index'));
    $this->post('/logout');

    $librarian = makeLibrarian($school);
    $librarian->forceFill(['password' => bcrypt('secret-pass')])->save();
    $this->post('/login', ['email' => $librarian->email, 'password' => 'secret-pass'])
        ->assertRedirect(route('library.index'));
});

test('неодобренного библиотекаря не пускают', function () {
    $school = makeSchool();
    $pending = User::factory()->create([
        'role' => 'librarian',
        'registration_status' => 'pending',
        'school_id' => $school->id,
        'password' => bcrypt('secret-pass'),
    ]);

    $this->post('/login', ['email' => $pending->email, 'password' => 'secret-pass'])
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

/* ══════════ 2. Библиотекарь → админ ══════════ */

test('все четыре формы библиотекаря доходят до админа', function () {
    $school = makeSchool('7');
    $librarian = makeLibrarian($school);
    $admin = makeAdmin();

    // Анкета
    $this->actingAs($librarian)->post(route('library.profile.store'), [
        'institution' => 'МТМУ № 7',
        'values' => ['address' => 'ш. Хуҷанд, к. Ленин 12', 'students_total' => '640'],
    ])->assertSessionHasNoErrors();

    // Омор
    $this->actingAs($librarian)->post(route('library.statistics.store'), [
        'school_number' => '7',
        'stats' => omorPayload(5, ['classes' => 2, 'students' => 47, 'girls' => 23]),
    ])->assertSessionHasNoErrors();

    // Отчётная форма
    $this->actingAs($librarian)->post(route('library.report.store'), [
        'report' => [1 => ['subject' => 'Забони тоҷикӣ с. 5', 'students_2026' => '47', 'total_books' => '31']],
    ])->assertSessionHasNoErrors();

    // Эҳтиёҷоти маводҳо
    $this->actingAs($librarian)->post(route('library.materials.store'), [
        'school_number' => '7',
        'director' => 'Раҳимов А.',
        'materials' => [1 => ['name' => 'Дафтарчаи аъзогии китобхона', 'quantity' => '120']],
    ])->assertSessionHasNoErrors();

    $expected = [
        'anketa' => 'ш. Хуҷанд, к. Ленин 12',
        'omor' => '47',
        'report' => 'Забони тоҷикӣ с. 5',
        'materials' => 'Дафтарчаи аъзогии китобхона',
    ];

    foreach ($expected as $key => $needle) {
        $this->actingAs($admin)
            ->get(route('admin.form-view', [$school->id, $key]))
            ->assertOk()
            ->assertSee($needle, false)
            ->assertDontSee('Данные формы не найдены', false);
    }
});

test('отправка форм отмечается в панели админа', function () {
    $school = makeSchool('7');
    $librarian = makeLibrarian($school);
    $admin = makeAdmin();

    $this->actingAs($librarian)
        ->post(route('library.send'), ['forms' => ['anketa', 'omor', 'report', 'materials']])
        ->assertSessionHasNoErrors();

    expect(DB::table('form_submissions')->where('user_id', $librarian->id)->count())->toBe(4);

    $this->actingAs($admin)->get(route('admin.index'))->assertOk()
        ->assertSee('Отправленные формы', false)
        ->assertSee($librarian->email, false)
        ->assertSee('Отправлена', false);
});

test('каждая форма выгружается в PDF', function () {
    $school = makeSchool('7');
    $librarian = makeLibrarian($school);
    $admin = makeAdmin();

    $this->actingAs($librarian)->post(route('library.statistics.store'), [
        'school_number' => '7',
        'stats' => omorPayload(5, ['classes' => 2, 'students' => 47, 'girls' => 23]),
    ]);

    foreach (['anketa', 'omor', 'report', 'materials'] as $key) {
        $response = $this->actingAs($admin)
            ->get(route('admin.form-view', [$school->id, $key]) . '?pdf=1')
            ->assertOk();

        expect(substr($response->getContent(), 0, 4))->toBe('%PDF');
    }
});

test('данные одной школы не видны в форме другой', function () {
    $mine = makeSchool('7');
    $other = makeSchool('8');
    $librarian = makeLibrarian($mine);
    $admin = makeAdmin();

    $this->actingAs($librarian)->post(route('library.profile.store'), [
        'institution' => 'МТМУ № 7',
        'values' => ['address' => 'Секретный адрес школы 7'],
    ]);

    $this->actingAs($admin)->get(route('admin.form-view', [$other->id, 'anketa']))
        ->assertOk()
        ->assertDontSee('Секретный адрес школы 7', false);
});

/* ══════════ 3. Админ → библиотекарь ══════════ */

test('поле, добавленное админом, появляется у библиотекаря и ответ возвращается админу', function () {
    $school = makeSchool('7');
    $librarian = makeLibrarian($school);
    $admin = makeAdmin();

    // Админ добавляет поле
    $this->actingAs($admin)->post(route('admin.custom-fields.store'), [
        'form_key' => 'anketa',
        'label' => 'Шумораи ноутбукҳо',
        'type' => 'number',
        'required' => '1',
    ])->assertRedirect();

    $field = CustomFormField::firstOrFail();

    // Библиотекарь его видит
    $this->actingAs($librarian)->get(route('library.index'))->assertOk()
        ->assertSee('Шумораи ноутбукҳо', false)
        ->assertSee("custom[{$field->id}]", false);

    // Заполняет
    $this->actingAs($librarian)->post(route('library.profile.store'), [
        'institution' => 'МТМУ № 7',
        'custom' => [$field->id => '14'],
    ])->assertSessionHasNoErrors();

    // Ответ виден админу
    $this->actingAs($admin)->get(route('admin.form-view', [$school->id, 'anketa']))
        ->assertOk()
        ->assertSee('Шумораи ноутбукҳо', false)
        ->assertSee('14', false);
});

test('удалённое админом поле исчезает у библиотекаря', function () {
    $school = makeSchool('7');
    $librarian = makeLibrarian($school);
    $admin = makeAdmin();
    $field = CustomFormField::create(['label' => 'Временное поле', 'type' => 'text', 'order' => 1]);

    $this->actingAs($librarian)->get(route('library.index'))->assertOk()
        ->assertSee('Временное поле', false);

    $this->actingAs($admin)->delete(route('admin.custom-fields.destroy', $field->id))->assertRedirect();

    $this->actingAs($librarian)->get(route('library.index'))->assertOk()
        ->assertDontSee('Временное поле', false);
});

test('учебник админа появляется в отчётной форме библиотекаря', function () {
    $school = makeSchool('7');
    $librarian = makeLibrarian($school);
    $admin = makeAdmin();

    $this->actingAs($admin)->post(route('admin.books.store'), [
        'title' => 'Информатика с. 9', 'grade' => 9, 'language' => 'tajik',
    ])->assertRedirect();

    $book = Book::firstOrFail();

    $report = function () use ($librarian) {
        $html = $this->actingAs($librarian)->get(route('library.index'))->assertOk()->getContent();
        $from = strpos($html, 'id="page-report"');

        return substr($html, $from, strpos($html, '<section', $from + 10) - $from);
    };

    expect($report())->toContain('Информатика с. 9');

    // Правка
    $this->actingAs($admin)->patch(route('admin.books.update', $book), [
        'title' => 'Информатика с. 9 (нав)', 'grade' => 9, 'language' => 'tajik',
    ])->assertRedirect();

    expect($report())->toContain('Информатика с. 9 (нав)');

    // Удаление
    $this->actingAs($admin)->delete(route('admin.books.destroy', $book))->assertRedirect();

    expect($report())->not->toContain('Информатика с. 9');
});

test('одобрение заявки открывает библиотекарю доступ', function () {
    $school = makeSchool('7');
    $admin = makeAdmin();
    $pending = User::factory()->create([
        'role' => 'librarian',
        'registration_status' => 'pending',
        'school_id' => $school->id,
    ]);

    // До одобрения кабинет закрыт заслонкой «Заявка отправлена»
    $this->actingAs($pending)->get(route('library.index'))->assertOk()
        ->assertSee('Ваш личный кабинет будет доступен после одобрения', false);

    // И записывать данные нельзя
    $this->actingAs($pending)->post(route('library.report.store'), [
        'report' => [1 => ['subject' => 'X', 'total_books' => '1']],
    ])->assertForbidden();

    $this->actingAs($admin)
        ->patchJson(route('admin.users.status', $pending), ['status' => 'approved'])
        ->assertOk();

    $this->actingAs($pending->fresh())->get(route('library.index'))->assertOk()
        ->assertDontSee('Ваш личный кабинет будет доступен после одобрения', false);
});

test('блокировка закрывает библиотекарю доступ', function () {
    $school = makeSchool('7');
    $admin = makeAdmin();
    $librarian = makeLibrarian($school);

    $this->actingAs($librarian)->get(route('library.index'))->assertOk()
        ->assertDontSee('Ваш личный кабинет будет доступен после одобрения', false);

    $this->actingAs($admin)
        ->patchJson(route('admin.users.status', $librarian), ['status' => 'blocked'])
        ->assertOk();

    // После блокировки формы перестают принимать данные
    $this->actingAs($librarian->fresh())->post(route('library.report.store'), [
        'report' => [1 => ['subject' => 'X', 'total_books' => '1']],
    ])->assertForbidden();
});

/* ══════════ 4. Разграничение прав ══════════ */

test('библиотекарь не может пользоваться действиями админа', function () {
    $school = makeSchool('7');
    $librarian = makeLibrarian($school);
    $other = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved']);
    $book = Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);
    $field = CustomFormField::create(['label' => 'X', 'type' => 'text', 'order' => 1]);

    $this->actingAs($librarian)->post(route('admin.books.store'), ['title' => 'X', 'language' => 'tajik'])->assertForbidden();
    $this->actingAs($librarian)->patch(route('admin.books.update', $book), ['title' => 'X', 'language' => 'tajik'])->assertForbidden();
    $this->actingAs($librarian)->delete(route('admin.books.destroy', $book))->assertForbidden();
    $this->actingAs($librarian)->post(route('admin.custom-fields.store'), ['form_key' => 'anketa', 'label' => 'X', 'type' => 'text'])->assertForbidden();
    $this->actingAs($librarian)->delete(route('admin.custom-fields.destroy', $field->id))->assertForbidden();
    $this->actingAs($librarian)->get(route('admin.form-view', [$school->id, 'anketa']))->assertForbidden();
    $this->actingAs($librarian)->patchJson(route('admin.users.status', $other), ['status' => 'blocked'])->assertForbidden();

    expect(Book::count())->toBe(1)->and(CustomFormField::count())->toBe(1);
});

test('администратора нельзя заблокировать или удалить', function () {
    $admin = makeAdmin();
    $another = makeAdmin();

    $this->actingAs($admin)
        ->patchJson(route('admin.users.status', $another), ['status' => 'blocked'])
        ->assertStatus(422);

    $this->actingAs($admin)
        ->deleteJson(route('admin.users.destroy', $another))
        ->assertStatus(422);

    expect($another->fresh()->registration_status)->toBe('approved');
});

/* ══════════ 5. Доступ без входа ══════════ */

test('гость не может писать в формы библиотекаря', function () {
    makeSchool('7');
    Book::create(['grade' => 1, 'title' => 'Алифбо с. 1', 'language' => 'tajik']);

    $probes = [
        ['/library/report', ['report' => [1 => ['subject' => 'X', 'total_books' => '999']]]],
        ['/library/materials', ['materials' => [1 => ['name' => 'X', 'quantity' => '999']]]],
        ['/library/send', ['forms' => ['omor']]],
        ['/library/import/apply', ['rows' => [['title' => 'Алифбо с. 1', 'grade' => 1, 'change' => 777]]]],
        ['/library/statistics', ['school_number' => '7', 'stats' => omorPayload(1, ['classes' => 1, 'students' => 1, 'girls' => 1])]],
        ['/library/profile', ['institution' => 'X']],
    ];

    foreach ($probes as [$url, $data]) {
        $this->post($url, $data)->assertRedirect('/login');
    }

    // Ни одна запись не должна была появиться
    expect(DB::table('report_rows')->count())->toBe(0)
        ->and(DB::table('library_materials')->count())->toBe(0)
        ->and(DB::table('form_submissions')->count())->toBe(0)
        ->and(DB::table('library_statistics')->count())->toBe(0);
});

test('гость не может писать в админские действия', function () {
    $school = makeSchool('7');
    $user = makeLibrarian($school);

    foreach ([
        ['/admin/users/status', ['id' => $user->id, 'status' => 'blocked']],
        ['/admin/library/anketa/store', ['data' => ['x' => 'y']]],
        ['/admin/books', ['title' => 'X', 'language' => 'tajik']],
        ['/admin/custom-fields', ['label' => 'X', 'type' => 'text']],
    ] as [$url, $data]) {
        $this->post($url, $data)->assertRedirect('/login');
    }

    expect(Book::count())->toBe(0)
        ->and(CustomFormField::count())->toBe(0)
        ->and($user->fresh()->registration_status)->toBe('approved');
});

/* ══════════ 6. Язык обучения по умолчанию ══════════ */

test('без языка в профиле библиотекарь видит таджикский, а не всё подряд', function () {
    $school = makeSchool('7');
    $librarian = User::factory()->create([
        'role' => 'librarian',
        'registration_status' => 'approved',
        'school_id' => $school->id,
        'study_language' => null,
    ]);

    Book::create(['grade' => 1, 'title' => 'Алифбо тоҷикӣ', 'language' => 'tajik']);
    Book::create(['grade' => 1, 'title' => 'Ona tili 1-sinf', 'language' => 'uzbek']);

    $report = function (string $q = '') use ($librarian) {
        $html = $this->actingAs($librarian)->get(route('library.index') . $q)->assertOk()->getContent();
        $from = strpos($html, 'id="page-report"');

        return substr($html, $from, strpos($html, '<section', $from + 10) - $from);
    };

    expect($report())->toContain('Алифбо тоҷикӣ')
        ->and($report())->not->toContain('Ona tili 1-sinf');

    // «Все языки» по-прежнему доступны явным выбором
    expect($report('?lang=all'))->toContain('Ona tili 1-sinf');
});

test('сидер школ проставляет язык обучения', function () {
    $this->seed(\Database\Seeders\SchoolsSeeder::class);

    expect(User::where('role', 'librarian')->whereNull('study_language')->count())->toBe(0)
        ->and(User::where('role', 'librarian')->count())->toBe(93);
});
