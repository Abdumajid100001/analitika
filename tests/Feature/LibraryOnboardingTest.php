<?php

use App\Models\LibraryProfile;
use App\Models\User;

test('approved librarian can save the onboarding library profile', function () {
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved', 'onboarding_seen' => false]);

    $this->actingAs($librarian)
        ->post(route('library.profile.store'), [
            'institution' => 'Мактаби № 1',
            'values' => ['computers' => '4', 'word_skill' => 'ҳа'],
        ])
        ->assertRedirect(route('library.index'));

    expect(LibraryProfile::where('user_id', $librarian->id)->firstOrFail()->data)
        ->toMatchArray(['institution' => 'Мактаби № 1', 'computers' => '4', 'word_skill' => 'ҳа'])
        ->and($librarian->fresh()->onboarding_seen)->toBeTrue();
});

test('library profile cannot be changed ten minutes after it was submitted', function () {
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved', 'onboarding_seen' => true]);
    $profile = LibraryProfile::create([
        'user_id' => $librarian->id,
        'data' => ['institution' => 'Мактаби № 1', 'computers' => '2'],
    ]);
    $profile->forceFill(['created_at' => now()->subMinutes(10)])->save();

    $this->actingAs($librarian)
        ->post(route('library.profile.store'), [
            'institution' => 'Дигар муассиса',
            'values' => ['computers' => '10'],
        ])
        ->assertRedirect(route('library.index'))
        ->assertSessionHas('error');

    expect($profile->fresh()->data)->toMatchArray(['institution' => 'Мактаби № 1', 'computers' => '2']);

    $this->actingAs($librarian)
        ->get(route('library.index'))
        ->assertOk()
        ->assertSee('Анкета библиотеки');
});
