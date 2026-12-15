<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeding an empty user table creates only one working admin login', function () {
    // The default users migration normally creates this account before seeding.
    User::where('email', 'admin@coffee.test')->delete();

    $this->seed();
    $this->seed();

    $admin = User::sole();
    expect($admin->hasRole('admin'))->toBeTrue();
    $this->post('/login/admin', [
        'email' => 'admin@coffee.test',
        'password' => 'admin12345',
    ])->assertRedirect(route('admin.index'));
    $this->assertAuthenticatedAs($admin);

    foreach (['categories', 'products', 'cashier_attendances', 'orders', 'order_items'] as $table) {
        $this->assertDatabaseCount($table, 0);
    }
});

test('seeding preserves an existing admin after login details change', function () {
    $admin = User::sole();
    $admin->update(['email' => 'owner@example.com', 'password' => 'changed-password']);

    $this->seed();

    expect(User::sole()->is($admin))->toBeTrue();
    $this->post('/login/admin', [
        'email' => 'owner@example.com',
        'password' => 'changed-password',
    ])->assertRedirect(route('admin.index'));
});
