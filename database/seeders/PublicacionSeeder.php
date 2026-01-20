<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PublicacionJTS;
use App\Models\UserJTS;

class PublicacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Ensure there are users to associate with publicaciones
        //3 publblicaciones por usuario
        $users = UserJTS::all();
        foreach ($users as $user) {
            PublicacionJTS::factory()->count(3)->create([
                'user_id' => $user->id,
            ]);
        }

    }
}
