<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class DevToolsSeeder extends Seeder
{
    public function run()
    {
        SystemSetting::updateOrCreate(
            ['key' => 'dev_tools_enabled'],
            [
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'development'
            ]
        );

        SystemSetting::updateOrCreate(
            ['key' => 'debug_bar_enabled'],
            [
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'development'
            ]
        );
    }
}