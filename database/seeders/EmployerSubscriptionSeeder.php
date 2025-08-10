<?php

namespace Database\Seeders;

use App\Models\{Employer, EmployerPackage, EmployerSubscription};
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EmployerSubscriptionSeeder extends Seeder
{
    public function run()
    {
        $employers = Employer::all();
        $packages = EmployerPackage::all();

        // Create active subscriptions
        foreach ($employers as $employer) {
            $package = $packages->random();
            
            EmployerSubscription::create([
                'employer_id' => $employer->id,
                'employer_package_id' => $package->id,
                'starts_at' => Carbon::now()->subDays(rand(1, 30)),
                'ends_at' => Carbon::now()->addDays(30),
                'status' => 'active',
                'features' => $package->features,
                'payment_method' => ['credit_card', 'bank_transfer', 'invoice'][rand(0, 2)]
            ]);
        }

        // Create some expired/trial subscriptions
        EmployerSubscription::factory()
            ->count(5)
            ->create([
                'status' => 'expired',
                'ends_at' => Carbon::now()->subDays(rand(1, 30))
            ]);

        EmployerSubscription::factory()
            ->count(3)
            ->create([
                'status' => 'trial',
                'ends_at' => Carbon::now()->addDays(7)
            ]);
    }
}