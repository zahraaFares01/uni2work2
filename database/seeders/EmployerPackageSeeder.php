<?php

namespace Database\Seeders;

use App\Models\EmployerPackage;
use Illuminate\Database\Seeder;

class EmployerPackageSeeder extends Seeder
{
    public function run()
    {
        $packages = [
            [
                'name' => 'Starter',
                'price' => 0,
                'job_listings_limit' => 1,
                'features' => json_encode([
                    'Basic profile',
                    '1 active job posting',
                    'Standard applications'
                ]),
                'is_featured' => false
            ],
            [
                'name' => 'Professional',
                'price' => 199,
                'job_listings_limit' => 10,
                'features' => json_encode([
                    'Enhanced visibility',
                    'AI candidate matching',
                    'Analytics dashboard'
                ]),
                'is_featured' => true
            ],
            [
                'name' => 'Enterprise',
                'price' => 499,
                'job_listings_limit' => null,
                'features' => json_encode([
                    'Unlimited postings',
                    'Dedicated account manager',
                    'University partnerships'
                ]),
                'is_featured' => true
            ]
        ];

        foreach ($packages as $package) {
            EmployerPackage::create($package);
        }
    }
}