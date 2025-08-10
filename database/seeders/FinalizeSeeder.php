<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;

class FinalizeSeeder extends Seeder
{
    public function run()
    {
        // Only run scout commands if Scout is enabled
        if (Config::get('scout.driver') && Config::get('scout.driver') !== 'null') {
            try {
                Artisan::call('scout:import', ['model' => 'App\Models\JobListing']);
                Artisan::call('scout:import', ['model' => 'App\Models\Student']);
                $this->command->info('✔ Search indexes rebuilt');
            } catch (\Exception $e) {
                $this->command->error('Scout import failed: ' . $e->getMessage());
            }
        }
        
        // Cache optimization
        Artisan::call('optimize');
        Artisan::call('cache:clear');
        
        // Create storage symlink
        try {
            Artisan::call('storage:link');
            $this->command->info('✔ Storage link created');
        } catch (\Exception $e) {
            $this->command->error('Storage link failed: ' . $e->getMessage());
        }
        
        // Generate OAuth keys if not exists
        if (!file_exists(storage_path('oauth-private.key'))) {
            try {
                Artisan::call('passport:install');
                $this->command->info('✔ OAuth keys generated');
            } catch (\Exception $e) {
                $this->command->error('Passport install failed: ' . $e->getMessage());
            }
        }
        
        $this->command->info('✔ System optimization completed');
        $this->command->info('✔ Application cache cleared');
    }
}