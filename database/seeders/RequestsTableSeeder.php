<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Request;
use App\Models\User;

class RequestsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Находим мастеров
        $master1 = User::where('email', 'master1@example.com')->first();
        $master2 = User::where('email', 'master2@example.com')->first();

        // Создаем тестовые заявки
        Request::create([
            'clientName' => 'Иван Петров',
            'phone' => '+7 (999) 123-45-67',
            'address' => 'ул. Ленина, д. 10, кв. 5',
            'problemText' => 'Стиральная машина не включается',
            'status' => 'new',
            'assigned_to' => null
        ]);

        Request::create([
            'clientName' => 'Мария Сидорова',
            'phone' => '+7 (999) 234-56-78',
            'address' => 'ул. Гагарина, д. 15, кв. 20',
            'problemText' => 'Холодильник не морозит',
            'status' => 'assigned',
            'assigned_to' => $master1->id
        ]);

        Request::create([
            'clientName' => 'Алексей Иванов',
            'phone' => '+7 (999) 345-67-89',
            'address' => 'пр. Мира, д. 7, кв. 12',
            'problemText' => 'Телевизор не показывает',
            'status' => 'in_progress',
            'assigned_to' => $master2->id
        ]);

        Request::create([
            'clientName' => 'Елена Козлова',
            'phone' => '+7 (999) 456-78-90',
            'address' => 'ул. Советская, д. 3, кв. 8',
            'problemText' => 'Посудомоечная машина течет',
            'status' => 'done',
            'assigned_to' => $master1->id
        ]);

        Request::create([
            'clientName' => 'Дмитрий Новиков',
            'phone' => '+7 (999) 567-89-01',
            'address' => 'ул. Пушкина, д. 5, кв. 15',
            'problemText' => 'Микроволновка дымится',
            'status' => 'canceled',
            'assigned_to' => null
        ]);

        $this->command->info('Тестовые заявки созданы!');
    }
}