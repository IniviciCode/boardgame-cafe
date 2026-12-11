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
            // Main Floor / Indoor
            ['table_number' => 'T1', 'capacity' => 4, 'zone' => 'Indoor', 'status' => 'Available'],
            ['table_number' => 'T2', 'capacity' => 4, 'zone' => 'Indoor', 'status' => 'Available'],
            ['table_number' => 'T3', 'capacity' => 2, 'zone' => 'Indoor', 'status' => 'Available'],
            ['table_number' => 'T4', 'capacity' => 6, 'zone' => 'Indoor', 'status' => 'Available'],
            ['table_number' => 'T5', 'capacity' => 4, 'zone' => 'Indoor', 'status' => 'Available'],
            ['table_number' => 'T6', 'capacity' => 6, 'zone' => 'Indoor', 'status' => 'Available'],

            // Patio / Outdoor
            ['table_number' => 'P1', 'capacity' => 4, 'zone' => 'Patio', 'status' => 'Available'],
            ['table_number' => 'P2', 'capacity' => 4, 'zone' => 'Patio', 'status' => 'Available'],
            ['table_number' => 'P3', 'capacity' => 6, 'zone' => 'Patio', 'status' => 'Available'],

            // VIP / Private Rooms
            ['table_number' => 'V1', 'capacity' => 8, 'zone' => 'VIP Room', 'status' => 'Available'],
            ['table_number' => 'V2', 'capacity' => 10, 'zone' => 'VIP Room', 'status' => 'Available'],

            // Counter / Bar (Solo or quick drinks/snacks)
            ['table_number' => 'B1', 'capacity' => 1, 'zone' => 'Counter', 'status' => 'Available'],
            ['table_number' => 'B2', 'capacity' => 1, 'zone' => 'Counter', 'status' => 'Available'],
            ['table_number' => 'B3', 'capacity' => 2, 'zone' => 'Counter', 'status' => 'Available'],

            // Lounge / Relaxed Seating
            ['table_number' => 'L1', 'capacity' => 4, 'zone' => 'Lounge', 'status' => 'Available'],
            ['table_number' => 'L2', 'capacity' => 4, 'zone' => 'Lounge', 'status' => 'Available'],
            ['table_number' => 'L3', 'capacity' => 6, 'zone' => 'Lounge', 'status' => 'Available'],

            // Showcase / Tournament Table
            ['table_number' => 'S1', 'capacity' => 8, 'zone' => 'Tournament', 'status' => 'Available'],
        ];

        foreach ($tables as $t) {
            CafeTable::firstOrCreate(
                ['table_number' => $t['table_number']],
                $t
            );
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