<?php

use App\Models\LibraryStatistic;
use App\Models\User;

test('approved librarian can save the omor form', function () {
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved']);

    $this->actingAs($librarian)->post(route('library.statistics.store'), [
        'school_number' => '14',
        'stats' => [
            1 => ['tajik' => ['classes' => 3, 'students' => 100, 'girls' => 80], 'uzbek' => ['classes' => 0, 'students' => 0, 'girls' => 0], 'russian' => ['classes' => 0, 'students' => 0, 'girls' => 0]],
        ],
    ])->assertRedirect(route('library.index'));

    expect(LibraryStatistic::where('user_id', $librarian->id)->firstOrFail()->data)
        ->toMatchArray([
            'school_number' => '14',
            'stats' => [
                1 => [
                    'tajik' => ['classes' => 3, 'students' => 100, 'girls' => 80],
                    'uzbek' => ['classes' => 0, 'students' => 0, 'girls' => 0],
                    'russian' => ['classes' => 0, 'students' => 0, 'girls' => 0],
                ],
            ],
        ]);
});
