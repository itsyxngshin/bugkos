<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
        {
            $roles = [
                [
                    'id' => 1,
                    'name' => 'Super Admin',
                    'description' => 'System architect with absolute platform control and ecosystem configuration access.'
                ],
                [
                    'id' => 2,
                    'name' => 'Admin',
                    'description' => 'Global moderator overseeing all university organizations, wide-scale events, and platform health.'
                ],
                [
                    'id' => 3,
                    'name' => 'Organization Officer',
                    'description' => 'Community leader with permissions to manage specific ecosystems, create events, and distribute Pagheras points.'
                ],
                [
                    'id' => 4,
                    'name' => 'Individual',
                    'description' => 'Standard student or external member participating in the ecosystem.'
                ],
            ];

            // Upsert prevents duplicate entries if the seeder is run multiple times
            DB::table('roles')->upsert($roles, ['id'], ['name', 'description']);
        }
}
