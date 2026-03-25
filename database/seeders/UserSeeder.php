<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User();
        $user->name = 'Nest Nadine Sala-ug';
        $user->email = 'nadine@dar.sur.com';
        $user->account_type = 'user';
        $user->password = bcrypt('nestNadine');
        $user->save();

        $user = new User();
        $user->name = 'DAR Records';
        $user->email = 'dar.records@gmail.com';
        $user->account_type = 'admin';
        $user->password = bcrypt('dar-records');
        $user->save();
    }
}
