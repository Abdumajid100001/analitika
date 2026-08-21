<?php

use App\Models\User;
use Illuminate\Support\Facades\Mail;

test('an administrator can approve a pending user application', function () {
    Mail::fake();
    $admin = User::factory()->create(['role' => 'admin', 'registration_status' => 'approved']);
    $applicant = User::factory()->create(['role' => 'librarian', 'registration_status' => 'pending']);

    $this->actingAs($admin)
        ->patchJson(route('admin.users.status', $applicant), ['status' => 'approved'])
        ->assertOk()
        ->assertJsonPath('status', 'approved');

    $applicant->refresh();
    expect($applicant->registration_status)->toBe('approved')
        ->and($applicant->approved_at)->not->toBeNull()
        ->and($applicant->access_message)->not->toBeNull();
});

test('a non administrator cannot approve user applications', function () {
    $librarian = User::factory()->create(['role' => 'librarian', 'registration_status' => 'approved']);
    $applicant = User::factory()->create(['role' => 'librarian', 'registration_status' => 'pending']);

    $this->actingAs($librarian)
        ->patchJson(route('admin.users.status', $applicant), ['status' => 'approved'])
        ->assertForbidden();

    expect($applicant->fresh()->registration_status)->toBe('pending');
});
