<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChirpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::count() < 3 ? collect([
            User::create([
                'name' => 'Alice Developer',
                'email' => 'alice@example.com',
                'password' => bcrypt('password')
            ]),
            User::create([
                'name' => 'Donny Darco',
                'email' => 'donny@example.com',
                'password' => bcrypt('password')
            ]),
            User::create([
                'name' => 'Xing Futai',
                'email' => 'xing@example.com',
                'password' => bcrypt('password')
            ]),
        ]) : User::latest()->take(3)->get();

        $chirps = [
            'Just discovered Laravel -where has this been all my life?',
            'Building something cool with Chirper today!',
            'Laravel\'s Eloquent ORM is pure magic',
            'Deployed my first app with Laravel Cloud. So smooth!',
            'Who else is loving Blade components?',
            'Friday deploys with Laravel? No problem!'
        ];

        foreach ($chirps as $chirp) {
            $users->random()->chirps()->create([
                'message' => $chirp,
                'created_at' => now()->subMinute(rand(5, 1440))
            ]);
        }
    }
}
