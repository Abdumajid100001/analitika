<?php

use App\Models\Book;
use App\Models\LibraryOperation;
use App\Models\User;
use Illuminate\Http\UploadedFile;

test('approved librarian can import a csv fund file and the operation is saved', function () {
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved']);
    Book::create(['title' => 'Математика', 'quantity' => 2]);
    $csv = "Название учебника;Класс;Количество;Состояние\nМатематика;6;5;Хорошее состояние\n";

    $this->actingAs($librarian)
        ->post(route('library.fund.import'), ['file' => UploadedFile::fake()->createWithContent('fund.csv', $csv)])
        ->assertOk()
        ->assertJsonPath('ok', true);

    expect(Book::where('title', 'Математика')->value('quantity'))->toBe(7)
        ->and(LibraryOperation::where('user_id', $librarian->id)->where('action', 'import')->exists())->toBeTrue();
});

test('approved librarian can save an operation in the journal', function () {
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved']);

    $this->actingAs($librarian)
        ->postJson(route('library.operations.store'), ['action' => 'export', 'description' => 'Экспорт журнала'])
        ->assertOk();

    expect(LibraryOperation::where('user_id', $librarian->id)->where('description', 'Экспорт журнала')->exists())->toBeTrue();
});
