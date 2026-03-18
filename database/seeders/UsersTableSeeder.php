<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем диспетчера
        User::create([
            'name' => 'Диспетчер',
            'email' => 'dispatcher@example.com',
            'password' => Hash::make('password'),
            'role' => 'dispatcher'
        ]);

        // Создаем двух мастеров
        User::create([
            'name' => 'Иванов (мастер)',
            'email' => 'master1@example.com',
            'password' => Hash::make('password'),
            'role' => 'master'
        ]);

        User::create([
            'name' => 'Петров (мастер)',
            'email' => 'master2@example.com',
            'password' => Hash::make('password'),
            'role' => 'master'
        ]);
        
        $this->command->info('Пользователи успешно созданы!');
    }
}