<?php

use Src\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Src\Infrastructure\Persistence\Eloquent\Models\RoleModel;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class);

test('user can have multiple roles', function () {
    $user = UserModel::create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => bcrypt('password'),
    ]);

    $landlord = RoleModel::create(['name' => 'landlord']);
    $tenant = RoleModel::create(['name' => 'tenant']);

    $user->roles()->attach([$landlord->id, $tenant->id]);

    expect($user->roles)->toHaveCount(2);
    expect($user->hasRole('landlord'))->toBeTrue();
    expect($user->hasRole('tenant'))->toBeTrue();
});

test('user can check if they do not have a role', function () {
    $user = UserModel::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => bcrypt('password'),
    ]);

    $role = RoleModel::create(['name' => 'landlord']);

    expect($user->hasRole('landlord'))->toBeFalse();
});

test('jwt custom claims contain user roles', function () {
    $user = UserModel::create([
        'name' => 'Tester',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);

    $role = RoleModel::create(['name' => 'admin']);
    $user->roles()->attach($role->id);

    $claims = $user->getJWTCustomClaims();

    expect($claims)->toHaveKey('roles');
    expect($claims['roles'])->toContain('admin');
});
