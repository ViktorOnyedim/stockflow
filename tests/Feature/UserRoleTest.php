<?php

use App\Models\User;
use App\Enums\UserRole;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('admin user has correct role', function () {
    $user = User::factory()->create(['role' => UserRole::ADMIN]);

    expect($user->role)->toBe(UserRole::ADMIN);
    expect($user->role->value)->toBe('admin');
});

test('default user is a viewer', function () {
    $user = User::factory()->create();
    $user->refresh();

    expect($user->role)->toBe(UserRole::VIEWER);
});