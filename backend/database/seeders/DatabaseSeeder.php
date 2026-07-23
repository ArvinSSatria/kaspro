<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $company = Company::create([
            'name' => 'System Platform',
            'code' => 'SYS',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'company_id' => null, // Platform Super Admin
            'is_active' => true,
        ]);
        
        User::factory()->create([
            'name' => 'Company Admin',
            'email' => 'company@example.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
            'is_active' => true,
        ]);
    }
}
