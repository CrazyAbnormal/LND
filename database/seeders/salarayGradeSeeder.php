<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SalaryGrade;


class salarayGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sg = [
            [
                'salary_grade'=> 3,
            ],
            [
                'salary_grade'=> 4,
            ],
            [
                'salary_grade'=> 6,
            ],
            [
                'salary_grade'=> 9,
            ],
            [
                'salary_grade'=> 10,
            ],
            [
                'salary_grade'=> 11,
            ],
            [
                'salary_grade'=> 12,
            ],
            [
                'salary_grade'=> 14,
            ],
            [
                'salary_grade'=> 15,
            ],
            [
                'salary_grade'=> 18,
            ],
            [
                'salary_grade'=> 20,
            ],
        ];

        foreach ($sg as $item) {
            SalaryGrade::updateOrCreate(
                ['salary_grade' => (string) $item['salary_grade']],
                ['salary_grade' => (string) $item['salary_grade']]
            );
        }

    }
}
