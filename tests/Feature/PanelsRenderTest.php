<?php

use App\Models\{Book, CustomFormField, School, User};
use Illuminate\Support\Facades\DB;

test('обе панели рендерятся без дублей страниц', function () {
    $school = School::create(['number' => '1', 'name' => '№ 1', 'status' => 'active']);
    $lib = User::factory()->create([
        'role' => 'librarian', 'registration_status' => 'approved',
        'school_id' => $school->id, 'study_language' => 'tajik',
    ]);
    $admin = User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);

    Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);
    CustomFormField::create(['label' => 'Шумораи ноутбукҳо', 'type' => 'number', 'order' => 1]);
    DB::table('form_submissions')->insert([
        'form_key' => 'omor', 'user_id' => $lib->id,
        'submitted_at' => now(), 'created_at' => now(), 'updated_at' => now(),
    ]);

    $adminHtml = $this->actingAs($admin)->get(route('admin.index'))->assertOk()->getContent();
    $libHtml = $this->actingAs($lib)->get(route('library.index'))->assertOk()->getContent();

    foreach (['админ' => $adminHtml, 'библиотекарь' => $libHtml] as $who => $html) {
        preg_match_all('/id="(page-[a-z]+)"/', $html, $m);
        expect($m[1])->toHaveCount(count(array_unique($m[1])), "дублирующиеся id страниц у: $who");
        expect($m[1])->not->toBeEmpty();
    }

    // Админ: страницы после чистки
    preg_match_all('/id="(page-[a-z]+)"/', $adminHtml, $m);
    expect($m[1])->toEqualCanonicalizing(
        ['page-users', 'page-schools', 'page-newform', 'page-fields', 'page-books', 'page-submissions']
    );

    // Удалённая дублирующая страница «Формы» и её вкладки не должны остаться
    expect($adminHtml)->not->toContain('id="page-forms"')
        ->and($adminHtml)->not->toContain('pane-anketa_admin')
        ->and($adminHtml)->not->toContain('class="ftab');

    // Библиотекарь: сгруппированная навигация и выделенное действие отправки
    expect($libHtml)->toContain('s-send-btn')
        ->and($libHtml)->toContain('Отправлено форм: 1 из 4')
        ->and($libHtml)->toContain('sent-dot');
});

test('в панели администратора ровно один активный раздел', function () {
    $admin = User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);

    $html = $this->actingAs($admin)->get(route('admin.index'))->assertOk()->getContent();
    expect(substr_count($html, '<section class="page active"'))->toBe(1);

    Book::create(['grade' => 5, 'title' => 'Математика с. 5', 'language' => 'tajik']);
    $html = $this->actingAs($admin)->get(route('admin.textbooks.language', 'tajik'))->assertOk()->getContent();
    expect(substr_count($html, '<section class="page active"'))->toBe(1)
        ->and($html)->toContain('id="page-books"');
});

test('админ больше не может сохранять анкету библиотекаря из своей панели', function () {
    $admin = User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);

    $html = $this->actingAs($admin)->get(route('admin.index'))->assertOk()->getContent();

    expect($html)->not->toContain(route('library.profile.store'));
});
