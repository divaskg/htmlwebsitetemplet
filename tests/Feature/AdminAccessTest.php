<?php

declare(strict_types=1);

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RolesAndPermissionsSeeder::class);
});

function userWithRole(string $role, bool $active = true): User
{
    $user = User::factory()->create(['is_active' => $active]);
    $user->assignRole($role);

    return $user;
}

it('redirects guests to the admin login', function (): void {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk();
});

it('lets a Super Admin open the admin panel and every resource', function (): void {
    $this->actingAs(userWithRole('Super Admin'));

    foreach (['/admin', '/admin/categories', '/admin/branches', '/admin/branch-routing-rules', '/admin/users'] as $path) {
        $this->get($path)->assertOk();
    }
});

it('blocks users without a role and inactive users', function (): void {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->actingAs(userWithRole('Sales', active: false))->get('/admin')->assertForbidden();
});

it('limits roles to their own areas', function (): void {
    $this->actingAs(userWithRole('Sales'));
    $this->get('/admin/users')->assertForbidden();
    $this->get('/admin/categories')->assertOk();

    $this->actingAs(userWithRole('Content Manager'));
    $this->get('/admin/users')->assertForbidden();
    $this->get('/admin/categories/create')->assertOk();

    $this->actingAs(userWithRole('Service'));
    $this->get('/admin/categories')->assertForbidden();
    $this->get('/admin/branches')->assertOk();
});
