<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Creates empty keys so they can be filled in admin. Existing values are never overwritten.
     */
    public function run(): void
    {
        $keys = [
            'contact.whatsapp' => false,
            'contact.phone' => false,
            'contact.sales_email' => false,
            'contact.service_head_email' => false,
            'analytics.ga4_id' => false,
            'analytics.gtm_id' => false,
            'recaptcha.site_key' => false,
            'recaptcha.secret_key' => true,
        ];

        foreach ($keys as $key => $encrypted) {
            if (! Setting::query()->where('key', $key)->exists()) {
                Setting::put($key, null, $encrypted);
            }
        }
    }
}
