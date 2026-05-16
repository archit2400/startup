<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@startupbridge.com',
            'role' => 'admin',
        ]);

        // Startup
        $startupUser = User::factory()->create([
            'name' => 'TechNova Startup',
            'email' => 'startup@startupbridge.com',
            'role' => 'startup',
        ]);
        $startupUser->startupProfile()->create([
            'startup_name' => 'TechNova Innovations',
            'industry' => 'Software',
            'funding_stage' => 'Seed',
            'description' => 'A cutting-edge SaaS for the modern age.',
        ]);

        // Corporate
        $corporateUser = User::factory()->create([
            'name' => 'Global Corp',
            'email' => 'corporate@startupbridge.com',
            'role' => 'corporate',
        ]);
        $corporateUser->corporateProfile()->create([
            'company_name' => 'Global Corporation Inc.',
            'industry' => 'Finance',
            'description' => 'Leading the world in financial technologies.',
        ]);
    }
}
