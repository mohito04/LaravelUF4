<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password123'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'User Test',
            'email' => 'user@user.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $ford = \App\Models\Brand::create(['name' => 'Ford']);
        $chevrolet = \App\Models\Brand::create(['name' => 'Chevrolet']);
        $porsche = \App\Models\Brand::create(['name' => 'Porsche']);

        $classic = \App\Models\Tag::create(['name' => 'Clásico']);
        $muscle = \App\Models\Tag::create(['name' => 'Muscle Car']);
        $sport = \App\Models\Tag::create(['name' => 'Sport']);

        $car1 = \App\Models\Car::create(['modelo' => 'Mustang', 'año' => 1967, 'potencia' => 320, 'user_id' => 1, 'brand_id' => $ford->id]);
        $car2 = \App\Models\Car::create(['modelo' => 'Camaro', 'año' => 1969, 'potencia' => 350, 'user_id' => 1, 'brand_id' => $chevrolet->id]);
        $car3 = \App\Models\Car::create(['modelo' => '911 Classic', 'año' => 1973, 'potencia' => 210, 'user_id' => 1, 'brand_id' => $porsche->id]);
        $car4 = \App\Models\Car::create(['modelo' => 'Corvette', 'año' => 1968, 'potencia' => 390, 'user_id' => 2, 'brand_id' => $chevrolet->id]);
        $car5 = \App\Models\Car::create(['modelo' => 'Charger', 'año' => 1970, 'potencia' => 425, 'user_id' => 2, 'brand_id' => $chevrolet->id]);

        $car1->tags()->attach([$classic->id, $muscle->id]);
        $car2->tags()->attach([$muscle->id]);
        $car3->tags()->attach([$classic->id, $sport->id]);
        $car4->tags()->attach([$sport->id]);
        $car5->tags()->attach([$muscle->id, $classic->id]);
    }
}
