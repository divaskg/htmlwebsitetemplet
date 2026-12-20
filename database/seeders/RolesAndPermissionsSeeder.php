<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    private const ACTIONS = ['view', 'create', 'update', 'delete'];

    /**
     * Resources that will exist across the build phases. Permissions are created
     * for all of them now so roles do not need to change later.
     *
     * @var list<string>
     */
    private const RESOURCES = [
        'categories', 'products', 'specifications', 'documents', 'download leads',
        'enquiries', 'service tickets', 'branches', 'routing rules', 'posts', 'pages',
        'clients', 'testimonials', 'banners', 'redirects', 'settings', 'users', 'api keys',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::RESOURCES as $resource) {
            foreach (self::ACTIONS as $action) {
                Permission::findOrCreate("{$action} {$resource}", 'web');
            }
        }
        Permission::findOrCreate('export data', 'web');
        Permission::findOrCreate('sync documents', 'web');
        Permission::findOrCreate('import products', 'web');

        $roles = [
            'Super Admin' => [],
            'Sales' => [
                ...$this->all('enquiries'), ...$this->all('download leads'),
                'view products', 'view categories', 'view documents', 'view branches',
                'export data',
            ],
            'Service' => [
                ...$this->all('service tickets'),
                'view branches', 'view routing rules', 'view products', 'export data',
            ],
            'Content Manager' => [
                ...$this->all('categories'), ...$this->all('products'), ...$this->all('specifications'),
                ...$this->all('documents'), ...$this->all('posts'), ...$this->all('pages'),
                ...$this->all('clients'), ...$this->all('testimonials'), ...$this->all('banners'),
                ...$this->all('redirects'),
                'view branches', 'import products', 'sync documents',
            ],
        ];

        foreach ($roles as $name => $permissions) {
            Role::findOrCreate($name, 'web')->syncPermissions($permissions);
        }
    }

    /**
     * @return list<string>
     */
    private function all(string $resource): array
    {
        return array_map(fn (string $a): string => "{$a} {$resource}", self::ACTIONS);
    }
}
