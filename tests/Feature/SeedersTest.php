<?php

declare(strict_types=1);

use App\Models\Branch;
use App\Models\BranchRoutingRule;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    config(['promotech.admin.email' => 'owner@example.test', 'promotech.admin.password' => 'a-long-test-password']);
    $this->seed(DatabaseSeeder::class);
});

it('seeds the eight categories', function (): void {
    expect(Category::query()->count())->toBe(8)
        ->and(Category::query()->where('slug', 'rail-drilling-machines')->exists())->toBeTrue();
});

it('seeds four branches with Kundli as head office and fallback', function (): void {
    expect(Branch::query()->count())->toBe(4)
        ->and(Branch::query()->where('is_head_office', true)->value('slug'))->toBe('kundli')
        ->and((int) Setting::get('service.fallback_branch_id'))->toBe(Branch::query()->where('slug', 'kundli')->value('id'));
});

it('seeds the default routing rules', function (): void {
    $stateBranch = fn (string $state): string => BranchRoutingRule::query()
        ->where('state', $state)->first()->branch->slug;

    expect($stateBranch('Haryana'))->toBe('kundli')
        ->and($stateBranch('Tamil Nadu'))->toBe('chennai')
        ->and($stateBranch('Telangana'))->toBe('bangalore')
        ->and($stateBranch('Goa'))->toBe('pune');
});

it('is safe to run the seeders twice', function (): void {
    $this->seed(DatabaseSeeder::class);

    expect(Category::query()->count())->toBe(8)
        ->and(Branch::query()->count())->toBe(4)
        ->and(User::query()->count())->toBe(1)
        ->and(User::query()->first()->hasRole('Super Admin'))->toBeTrue();
});

it('creates the four roles', function (): void {
    expect(Role::query()->pluck('name')->sort()->values()->all())
        ->toBe(['Content Manager', 'Sales', 'Service', 'Super Admin']);
});
