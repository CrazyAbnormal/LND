<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'nadine@dar.sur.com'],
            [
                'name' => 'Nest Nadine Sala-ug',
                'account_type' => 'user',
                'password' => Hash::make('nestNadine'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'dar.records@gmail.com'],
            [
                'name' => 'DAR Records',
                'account_type' => 'admin',
                'password' => Hash::make('dar-records'),
            ]
        );
    }
}
