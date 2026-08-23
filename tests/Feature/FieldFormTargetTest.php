<?php

use App\Models\{CustomFormField, School, User};
use Illuminate\Support\Facades\DB;

function targetAdmin(): User
{
    return User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);
}

function targetLibrarian(): User
{
    $school = School::create(['number' => '1', 'name' => '№ 1', 'language' => 'tajik', 'status' => 'active']);

    return User::factory()->create([
        'role' => 'librarian',
        'registration_status' => 'approved',
        'school_id' => $school->id,
        'study_language' => 'tajik',
    ]);
}

/** Вырезает разметку формы «Эҳтиёҷоти маводҳо». */
function materialsSection(string $html): string
{
    $from = strpos($html, 'id="page-materials"');

    return substr($html, $from, strpos($html, '<section', $from + 10) - $from);
}

/** Вырезает разметку анкеты библиотекаря. */
function anketaSection(string $html): string
{
    return substr($html, strpos($html, 'onboardingModal'));
}

test('в конструкторе есть выбор из двух форм', function () {
    $html = $this->actingAs(targetAdmin())->get(route('admin.index'))->assertOk()->getContent();

    preg_match('#<span>Форма</span>.*?</select>#su', $html, $select);
    preg_match_all('#>([^<>]+)</option>#u', $select[0] ?? '', $options);

    expect(array_map('trim', $options[1]))->toBe(['Анкета библиотекаря', 'Эҳтиёҷоти маводҳо']);
});

test('поле сохраняется с выбранной формой', function () {
    $this->actingAs(targetAdmin())->post(route('admin.custom-fields.store'), [
        'form_key' => 'materials',
        'label' => 'Миқдори дафтарҳо',
        'type' => 'number',
    ])->assertRedirect();

    $field = CustomFormField::firstOrFail();

    expect($field->form_key)->toBe('materials')
        ->and($field->label)->toBe('Миқдори дафтарҳо');
});

test('форма поля обязательна и проверяется', function () {
    $admin = targetAdmin();

    $this->actingAs($admin)
        ->post(route('admin.custom-fields.store'), ['label' => 'X', 'type' => 'text'])
        ->assertSessionHasErrors('form_key');

    $this->actingAs($admin)
        ->post(route('admin.custom-fields.store'), ['form_key' => 'omor', 'label' => 'X', 'type' => 'text'])
        ->assertSessionHasErrors('form_key');

    expect(CustomFormField::count())->toBe(0);
});

test('поле попадает только в свою форму', function () {
    $librarian = targetLibrarian();
    $admin = targetAdmin();

    foreach ([['anketa', 'Шумораи ноутбукҳо'], ['materials', 'Миқдори дафтарҳо']] as [$key, $label]) {
        $this->actingAs($admin)->post(route('admin.custom-fields.store'), [
            'form_key' => $key, 'label' => $label, 'type' => 'number',
        ])->assertRedirect();
    }

    $html = $this->actingAs($librarian)->get(route('library.index'))->assertOk()->getContent();

    expect(materialsSection($html))->toContain('Миқдори дафтарҳо')
        ->and(materialsSection($html))->not->toContain('Шумораи ноутбукҳо');

    expect(anketaSection($html))->toContain('Шумораи ноутбукҳо')
        ->and(anketaSection($html))->not->toContain('Миқдори дафтарҳо');
});

test('порядок полей считается внутри формы', function () {
    $admin = targetAdmin();

    foreach ([['anketa', 'A1'], ['anketa', 'A2'], ['materials', 'M1']] as [$key, $label]) {
        $this->actingAs($admin)->post(route('admin.custom-fields.store'), [
            'form_key' => $key, 'label' => $label, 'type' => 'text',
        ]);
    }

    expect(CustomFormField::where('label', 'A2')->value('order'))->toBe(2)
        ->and(CustomFormField::where('label', 'M1')->value('order'))->toBe(1);
});

test('ответ на поле формы маводҳо сохраняется и виден админу', function () {
    $librarian = targetLibrarian();
    $admin = targetAdmin();

    $this->actingAs($admin)->post(route('admin.custom-fields.store'), [
        'form_key' => 'materials', 'label' => 'Миқдори дафтарҳо', 'type' => 'number',
    ]);

    $field = CustomFormField::firstOrFail();

    $this->actingAs($librarian)->post(route('library.materials.store'), [
        'school_number' => '1',
        'materials' => [1 => ['name' => 'Дафтарчаи аъзогии китобхона', 'quantity' => '120']],
        'custom' => [$field->id => '35'],
    ])->assertSessionHasNoErrors();

    expect(DB::table('form_values')
        ->where('user_id', $librarian->id)->where('field_id', $field->id)->value('value'))->toBe('35');

    $school = $librarian->school;

    // Поле показывается в выгрузке своей формы
    $this->actingAs($admin)->get(route('admin.form-view', [$school->id, 'materials']))
        ->assertOk()
        ->assertSee('Миқдори дафтарҳо', false)
        ->assertSee('35', false);

    // И не протекает в чужую
    $this->actingAs($admin)->get(route('admin.form-view', [$school->id, 'anketa']))
        ->assertOk()
        ->assertDontSee('Миқдори дафтарҳо', false);
});

test('в списке полей видно, к какой форме относится каждое', function () {
    CustomFormField::create(['form_key' => 'anketa', 'label' => 'Поле анкеты', 'type' => 'text', 'order' => 1]);
    CustomFormField::create(['form_key' => 'materials', 'label' => 'Поле маводҳо', 'type' => 'text', 'order' => 1]);

    $html = $this->actingAs(targetAdmin())->get(route('admin.index'))->assertOk()->getContent();
    $page = substr($html, strpos($html, 'id="page-fields"'));
    $page = substr($page, 0, strpos($page, '<section') ?: null);

    expect($page)->toContain('Анкета библиотекаря')
        ->and($page)->toContain('Эҳтиёҷоти маводҳо')
        ->and($page)->toContain('Поле анкеты')
        ->and($page)->toContain('Поле маводҳо');
});
