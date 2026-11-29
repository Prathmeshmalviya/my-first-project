<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('branding.colors') as $key => $value) {
            SiteSetting::query()->firstOrCreate(
                ['group' => 'branding', 'key' => $key],
                ['value' => $value],
            );
        }
    }
}
