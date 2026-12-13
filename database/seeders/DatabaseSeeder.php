<?php

namespace Database\Seeders;

use App\Models\MatchZone;
use App\Models\SportMatch;
use App\Models\Stadium;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin CDM',
            'email' => 'admin@cdm2030.ma',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Agent Porte A',
            'email' => 'agent@cdm2030.ma',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'badge_number' => 'AGT-001',
            'assigned_gate' => 'Porte Nord A',
        ]);

        User::create([
            'name' => 'Spectateur Test',
            'email' => 'fan@cdm2030.ma',
            'password' => Hash::make('password'),
            'role' => 'spectator',
            'preferred_city' => 'Marrakech',
        ]);

        $stadiums = [
            ['name' => 'Grand Stade de Marrakech', 'city' => 'Marrakech', 'address' => 'Route de Casablanca', 'total_capacity' => 45240],
            ['name' => 'Grand Stade Hassan II', 'city' => 'Casablanca', 'address' => 'Benslimane', 'total_capacity' => 115000],
            ['name' => 'Stade Prince Moulay Abdellah', 'city' => 'Rabat', 'address' => 'Avenue Hassan II', 'total_capacity' => 68700],
            ['name' => 'Stade Ibn Batouta', 'city' => 'Tanger', 'address' => 'Route de Rabat', 'total_capacity' => 75000],
        ];

        $createdStadiums = [];
        foreach ($stadiums as $data) {
            $stadium = Stadium::create($data);
            $createdStadiums[$stadium->city] = $stadium;

            Zone::insert([
                ['stadium_id' => $stadium->id, 'name' => 'VIP', 'capacity' => 2000, 'created_at' => now(), 'updated_at' => now()],
                ['stadium_id' => $stadium->id, 'name' => 'Catégorie 1', 'capacity' => 15000, 'created_at' => now(), 'updated_at' => now()],
                ['stadium_id' => $stadium->id, 'name' => 'Catégorie 2', 'capacity' => 25000, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        $matches = [
            ['city' => 'Marrakech', 'home' => 'Maroc', 'away' => 'Espagne', 'date' => '2030-06-15 20:00:00', 'stage' => 'Phase de groupes'],
            ['city' => 'Casablanca', 'home' => 'Portugal', 'away' => 'Argentine', 'date' => '2030-06-18 17:00:00', 'stage' => 'Phase de groupes'],
            ['city' => 'Rabat', 'home' => 'France', 'away' => 'Brésil', 'date' => '2030-06-22 20:00:00', 'stage' => 'Huitième de finale'],
        ];

        foreach ($matches as $m) {
            $stadium = $createdStadiums[$m['city']];
            $match = SportMatch::create([
                'stadium_id' => $stadium->id,
                'admin_id' => $admin->id,
                'home_team' => $m['home'],
                'away_team' => $m['away'],
                'match_date' => $m['date'],
                'stage' => $m['stage'],
            ]);

            $prices = ['VIP' => 2500, 'Catégorie 1' => 1200, 'Catégorie 2' => 600];
            foreach ($stadium->zones as $zone) {
                MatchZone::create([
                    'sport_match_id' => $match->id,
                    'zone_id' => $zone->id,
                    'price' => $prices[$zone->name] ?? 500,
                    'available_seats' => $zone->capacity,
                ]);
            }
        }
    }
}