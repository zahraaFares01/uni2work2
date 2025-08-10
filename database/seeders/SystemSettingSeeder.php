<?php
// SystemSettingSeeder.php
namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Uni2Work+', 'type' => 'string'],
            ['key' => 'default_currency', 'value' => 'USD', 'type' => 'string'],
            ['key' => 'job_post_expiry_days', 'value' => '45', 'type' => 'int'],
            ['key' => 'max_student_applications', 'value' => '15', 'type' => 'int'],
            ['key' => 'ai_recommendation_threshold', 'value' => '0.75', 'type' => 'float'],
            ['key' => 'student_profile_completeness', 'value' => '80', 'type' => 'int'],
            ['key' => 'employer_verification_required', 'value' => '1', 'type' => 'bool']
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}