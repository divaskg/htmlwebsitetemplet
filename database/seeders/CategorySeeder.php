<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /** @var array<string, string> slug => name, in display order */
    public const CATEGORIES = [
        'plate-bevelling-machines' => 'Plate Bevelling Machines',
        'pipe-bevelling-machines' => 'Pipe Bevelling Machines',
        'welding-carriages-and-tractors' => 'Welding Carriages and Tractors',
        'cutting-automation' => 'Cutting Automation',
        'welding-heavy-automation' => 'Welding Heavy Automation',
        'rail-drilling-machines' => 'Rail Drilling Machines',
        'magnetic-drilling-machines' => 'Magnetic Drilling Machines',
        'hydraulic-punchers-and-presses' => 'Hydraulic Punchers and Presses',
    ];

    public function run(): void
    {
        $order = 1;
        foreach (self::CATEGORIES as $slug => $name) {
            Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'sort_order' => $order++],
            );
        }
    }
}
