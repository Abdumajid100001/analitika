<?php

use App\Models\Book;
use App\Models\CustomFormField;
use App\Models\School;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function admin(): User
{
    return User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);
}

function librarianOfSchool(School $school): User
{
    return User::factory()->create([
        'role' => 'librarian',
        'registration_status' => 'approved',
        'school_id' => $school->id,
    ]);
}

/* ─────────── Конструктор полей ─────────── */

test('администратор добавляет поле, и оно становится доступно пользователю', function () {
    $this->actingAs(admin())
        ->post(route('admin.custom-fields.store'), [
            'form_key' => 'anketa',
            'label' => 'Шумораи ноутбукҳо',
            'type' => 'number',
            'required' => '1',
        ])
        ->assertRedirect();

    $field = CustomFormField::firstOrFail();

    expect($field->label)->toBe('Шумораи ноутбукҳо')
        ->and($field->type)->toBe('number')
        ->and($field->required)->toBeTrue()
        ->and($field->order)->toBe(1);
});

test('доступны три типа поля', function () {
    $admin = admin();

    foreach (['text', 'number', 'textarea'] as $type) {
        $this->actingAs($admin)
            ->post(route('admin.custom-fields.store'), [
                'form_key' => 'anketa',
                'label' => 'Поле ' . $type,
                'type' => $type,
            ])
            ->assertRedirect();
    }

    expect(CustomFormField::pluck('type')->all())->toBe(['text', 'number', 'textarea']);
});

test('тип «список» больше не принимается — вариантов для него нет', function () {
    $this->actingAs(admin())
        ->post(route('admin.custom-fields.store'), [
            'form_key' => 'anketa',
            'label' => 'Интернет дорад',
            'type' => 'select',
            'options' => 'ҳа, не, қисман',
        ])
        ->assertSessionHasErrors('type');

    expect(CustomFormField::count())->toBe(0);
});

test('в конструкторе нет поля вариантов', function () {
    $html = $this->actingAs(admin())->get(route('admin.index'))->assertOk()->getContent();
    $page = substr($html, strpos($html, 'id="page-fields"'));
    $page = substr($page, 0, strpos($page, '<section') ?: null);

    expect($page)->not->toContain('Варианты')
        ->and($page)->not->toContain('name="options"')
        ->and($page)->not->toContain('>Список<');
});

test('не администратор не может добавлять поля', function () {
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved']);

    $this->actingAs($librarian)
        ->post(route('admin.custom-fields.store'), ['form_key' => 'anketa', 'label' => 'X', 'type' => 'text'])
        ->assertForbidden();

    expect(CustomFormField::count())->toBe(0);
});

test('администратор удаляет поле', function () {
    $field = CustomFormField::create(['label' => 'X', 'type' => 'text', 'order' => 1]);

    $this->actingAs(admin())
        ->delete(route('admin.custom-fields.destroy', $field->id))
        ->assertRedirect();

    expect(CustomFormField::count())->toBe(0);
});

test('ответ пользователя на поле админа сохраняется в form_values', function () {
    $school = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    $librarian = librarianOfSchool($school);
    $field = CustomFormField::create(['label' => 'Шумораи ноутбукҳо', 'type' => 'number', 'order' => 1]);

    $this->actingAs($librarian)
        ->post(route('library.profile.store'), [
            'institution' => '№ 1',
            'custom' => [$field->id => '14'],
        ]);

    expect(DB::table('form_values')
        ->where('user_id', $librarian->id)
        ->where('field_id', $field->id)
        ->value('value'))->toBe('14');
});

/* ─────────── Книги на трёх языках ─────────── */

test('каталог учебников открывается по каждому из трёх языков', function () {
    Book::create(['grade' => 5, 'title' => 'Забони тоҷикӣ с. 5', 'language' => 'tajik']);
    Book::create(['grade' => 5, 'title' => 'Русский язык 5 класс', 'language' => 'russian']);
    Book::create(['grade' => 5, 'title' => 'Ona tili 5-sinf', 'language' => 'uzbek']);

    $admin = admin();

    $expected = [
        'tajik' => ['Забони тоҷикӣ с. 5', 'Русский язык 5 класс'],
        'russian' => ['Русский язык 5 класс', 'Ona tili 5-sinf'],
        'uzbek' => ['Ona tili 5-sinf', 'Забони тоҷикӣ с. 5'],
    ];

    foreach ($expected as $language => [$shown, $hidden]) {
        $this->actingAs($admin)
            ->get(route('admin.textbooks.language', $language))
            ->assertOk()
            ->assertSee($shown, false)
            ->assertDontSee($hidden, false);
    }
});

test('неизвестный язык каталога даёт 404', function () {
    $this->actingAs(admin())->get('/admin/textbooks/french')->assertNotFound();
});

test('администратор добавляет учебник на выбранном языке', function () {
    $this->actingAs(admin())
        ->post(route('admin.books.store'), [
            'title' => 'Ona tili 5-sinf',
            'grade' => 5,
            'language' => 'uzbek',
        ])
        ->assertRedirect();

    $book = Book::firstOrFail();

    expect($book->title)->toBe('Ona tili 5-sinf')
        ->and($book->language)->toBe('uzbek')
        ->and($book->grade)->toBe(5);
});

test('учебник нельзя добавить с языком вне трёх поддерживаемых', function () {
    $this->actingAs(admin())
        ->post(route('admin.books.store'), ['title' => 'X', 'language' => 'french'])
        ->assertSessionHasErrors('language');

    expect(Book::count())->toBe(0);
});

/* ─────────── Просмотр и PDF ─────────── */

test('форма школы открывается таблицей с данными', function () {
    $school = School::create(['number' => '7', 'name' => '№ 7', 'status' => 'active']);
    $librarian = librarianOfSchool($school);
    $field = CustomFormField::create(['label' => 'Шумораи ноутбукҳо', 'type' => 'number', 'order' => 1]);

    DB::table('form_values')->insert([
        'user_id' => $librarian->id,
        'field_id' => $field->id,
        'value' => '14',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs(admin())
        ->get(route('admin.form-view', [$school->id, 'anketa']))
        ->assertOk()
        ->assertSee('<table', false)
        ->assertSee('Шумораи ноутбукҳо', false)
        ->assertSee('14', false)
        ->assertSee('pdf=1', false);
});

test('та же форма скачивается как PDF', function () {
    $school = School::create(['number' => '7', 'name' => '№ 7', 'status' => 'active']);
    $librarian = librarianOfSchool($school);
    $field = CustomFormField::create(['label' => 'Шумораи ноутбукҳо', 'type' => 'number', 'order' => 1]);

    DB::table('form_values')->insert([
        'user_id' => $librarian->id,
        'field_id' => $field->id,
        'value' => '14',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $response = $this->actingAs(admin())
        ->get(route('admin.form-view', [$school->id, 'anketa']) . '?pdf=1')
        ->assertOk();

    expect($response->headers->get('content-type'))->toContain('application/pdf')
        ->and($response->headers->get('content-disposition'))->toContain('attachment')
        ->and(substr($response->getContent(), 0, 4))->toBe('%PDF');
});

test('несуществующий ключ формы даёт 404', function () {
    $school = School::create(['number' => '7', 'name' => '№ 7', 'status' => 'active']);

    $this->actingAs(admin())
        ->get(route('admin.form-view', [$school->id, 'unknown']))
        ->assertNotFound();
});
