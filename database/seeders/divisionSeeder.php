<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Division;


class divisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $division = [
            [
                'division_name'=> 'Department of Agrarian Reform Municipal Office',
                'short_name'=> 'DARMO'
            ],
            [
                'division_name'=> 'Land Tenure and Improvement Division',
                'short_name'=> 'LTID'
            ],
            [
                'division_name'=> 'Department of Agrarian Reform Adjudication Board',
                'short_name'=> 'DARAB'
            ],
            [
                'division_name'=> 'Legal Division',
                'short_name'=> 'Legal'
            ],
            [
                'division_name'=> 'Support to Operation Division',
                'short_name'=> 'STOD'
            ],
            [
                'division_name'=> 'Provincial Agrarian Reform Program Officer Office',
                'short_name'=> 'PARPO Office'
            ],
            [
                'division_name'=> 'Program Beneficiaries Development Division',
                'short_name'=> 'PBDD'
            ]

        ];

        foreach ($division as $item) {
            Division::updateOrCreate(
                ['division_name' => $item['division_name']],
                ['short_name' => $item['short_name']]
            );
        }

    }
}
