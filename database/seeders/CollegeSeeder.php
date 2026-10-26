<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CollegeSeeder extends Seeder
{
    public function run(): void
    {
        $colleges = [
            [
                'id' => 1,
                'name' => 'College of Business Education and Management',
                'abbreviation' => 'CBEM'
            ],
            [
                'id' => 2,
                'name' => 'College of Science',
                'abbreviation' => 'CS'
            ],
            [
                'id' => 3,
                'name' => 'College of Engineering',
                'abbreviation' => 'CENG'
            ],
            [
                'id' => 4,
                'name' => 'College of Arts and Letters',
                'abbreviation' => 'CAL'
            ],
            [
                'id' => 5,
                'name' => 'College of Education',
                'abbreviation' => 'CE'
            ],
        ];

        DB::table('colleges')->upsert($colleges, ['id'], ['name', 'abbreviation']);
    }
}
