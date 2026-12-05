<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario Cliente
        User::updateOrCreate(
            ['email' => 'cliente@cutly.mx'],
            [
                'name' => 'Cliente Demo',
                'password' => Hash::make('123456'),
                'role' => 'client',
            ]
        );

        // 2. Usuario Barbero (Admin)
        $barber = User::updateOrCreate(
            ['email' => 'barbero@cutly.mx'],
            [
                'name' => 'Barbero Demo',
                'password' => Hash::make('123456'),
                'role' => 'barber',
            ]
        );

        // 3. Barbería inicial asociada al barbero
        Shop::updateOrCreate(
            ['user_id' => $barber->id],
            [
                'barber_name' => $barber->name,
                'name' => 'Distrito Barber',
                'location' => 'Centro, Av. Principal #120',
                'services' => [
                    ['name' => 'Corte clásico', 'price' => 150, 'duration' => 40],
                    ['name' => 'Fade / Desvanecido', 'price' => 180, 'duration' => 50],
                    ['name' => 'Corte + Barba', 'price' => 250, 'duration' => 60],
                ],
                'active' => true,
            ]
        );
    }
}