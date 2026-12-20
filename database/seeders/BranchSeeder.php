<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchRoutingRule;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Default state mapping from the project brief. Editable in admin.
     * Confirm the final mapping with PROMOTECH India.
     *
     * @var array<string, list<string>> branch slug => states
     */
    private const STATES = [
        'kundli' => [
            'Delhi', 'Haryana', 'Punjab', 'Rajasthan', 'Uttar Pradesh',
            'Himachal Pradesh', 'Uttarakhand', 'Jammu and Kashmir', 'Ladakh', 'Chandigarh',
        ],
        'chennai' => ['Tamil Nadu', 'Kerala', 'Andhra Pradesh'],
        'bangalore' => ['Karnataka', 'Telangana'],
        'pune' => ['Maharashtra', 'Gujarat', 'Goa', 'Madhya Pradesh'],
    ];

    public function run(): void
    {
        $branches = [
            'kundli' => [
                'name' => 'Kundli (head office)',
                'city' => 'Kundli',
                'address' => 'Plot 231, Phase 5, Sector 53, HSIIDC Kundli, Sonipat, Haryana 131028',
                'is_head_office' => true,
            ],
            'chennai' => ['name' => 'Chennai', 'city' => 'Chennai', 'is_head_office' => false],
            'bangalore' => ['name' => 'Bangalore', 'city' => 'Bangalore', 'is_head_office' => false],
            'pune' => ['name' => 'Pune', 'city' => 'Pune', 'is_head_office' => false],
        ];

        $order = 1;
        $models = [];
        foreach ($branches as $slug => $data) {
            $models[$slug] = Branch::query()->updateOrCreate(
                ['slug' => $slug],
                $data + ['sort_order' => $order++],
            );
        }

        foreach (self::STATES as $slug => $states) {
            foreach ($states as $state) {
                BranchRoutingRule::query()->updateOrCreate(
                    ['branch_id' => $models[$slug]->id, 'state' => $state, 'pin_prefix' => null],
                    ['priority' => 10],
                );
            }
        }

        if (Setting::get('service.fallback_branch_id') === null) {
            Setting::put('service.fallback_branch_id', (string) $models['kundli']->id);
        }
    }
}
