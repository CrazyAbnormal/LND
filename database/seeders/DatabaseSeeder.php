<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(divisionSeeder::class);
        $this->call(employmentStatusSeeder::class);
        $this->call(salarayGradeSeeder::class);
        $this->call(UserSeeder::class);

    }
}
