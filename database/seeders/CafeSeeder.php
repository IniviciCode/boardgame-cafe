<?php

namespace Database\Seeders;

use App\Models\BoardGame;
use App\Models\CafeTable;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CafeSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::firstOrCreate(
            ['email' => 'player@cafe.test'],
            [
                'name' => 'Test Player',
                'password' => Hash::make('password123'),
            ]
        );

        $tables = [
            ['table_number' => 'T1', 'capacity' => 4, 'zone' => 'Indoor'],
            ['table_number' => 'T2', 'capacity' => 6, 'zone' => 'Indoor'],
            ['table_number' => 'P1', 'capacity' => 4, 'zone' => 'Patio'],
        ];

        foreach ($tables as $t) {
            CafeTable::firstOrCreate(['table_number' => $t['table_number']], $t);
        }

        $games = [
            ['title' => 'Catan', 'genre' => 'Strategy', 'min_players' => 3, 'max_players' => 4, 'available_copies' => 2],
            ['title' => 'Uno', 'genre' => 'Card', 'min_players' => 2, 'max_players' => 10, 'available_copies' => 4],
            ['title' => 'Splendor', 'genre' => 'Strategy', 'min_players' => 2, 'max_players' => 4, 'available_copies' => 2],
            ['title' => 'Codenames', 'genre' => 'Party', 'min_players' => 4, 'max_players' => 8, 'available_copies' => 3],
        ];

        foreach ($games as $g) {
            BoardGame::firstOrCreate(['title' => $g['title']], $g);
        }
    }
}