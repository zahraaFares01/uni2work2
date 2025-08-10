<?php

namespace Database\Seeders;

use App\Models\University;
use Illuminate\Database\Seeder;

class UniversitySeeder extends Seeder
{
    private $universities = [
        ['name' => 'Stanford University', 'country' => 'USA', 'ranking' => 1],
        ['name' => 'MIT', 'country' => 'USA', 'ranking' => 2],
        ['name' => 'University of Oxford', 'country' => 'UK', 'ranking' => 3]
    ];

    public function run()
    {
        foreach ($this->universities as $university) {
            University::create($university);
        }
        
        University::factory()->count(7)->create();
    }
}