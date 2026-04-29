<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EmploymentStatus;


class employmentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = [
            [
                'employment_status'=> 'Regular',
                'short_name'=> 'R',
            ],
            [
                'employment_status'=> 'Coterminus to the Incumbent',
                'short_name'=> 'CTI',
            ],
            [
                'employment_status'=> 'Coterminus',
                'short_name'=> 'Coterm',
            ],
            [
                'employment_status'=> 'Presidential Appointee',
                'short_name'=> 'PA',
            ],
            [
                'employment_status'=> 'Contract of Service',
                'short_name'=> 'COS',
            ],
        ];

        foreach ($status as $item) {
            EmploymentStatus::updateOrCreate(
                ['employment_status' => $item['employment_status']],
                ['short_name' => $item['short_name']]
            );
        }

    }
}
