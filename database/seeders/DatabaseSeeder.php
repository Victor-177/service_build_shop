<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Executor;
use App\Models\Material;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Админ
        User::create([
            'username' => 'admin',
            'name' => 'Администратор',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+7 (999) 111-22-33',
        ]);

        // 2. Клиент
        User::create([
            'username' => 'client',
            'name' => 'Иван Клиентов',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'phone' => '+7 (999) 444-55-66',
        ]);

        // 3. Категории
        $floors = Category::create(['name' => 'Полы', 'slug' => 'floors']);
        $walls = Category::create(['name' => 'Стены и потолки', 'slug' => 'walls']);
        $electric = Category::create(['name' => 'Электрика', 'slug' => 'electric']);

        // 4. Материалы
        $laminat = Material::create(['name' => 'Ламинат 33 класс', 'unit' => 'м2', 'price_per_unit' => 1200.00]);
        $tile = Material::create(['name' => 'Керамическая плитка', 'unit' => 'м2', 'price_per_unit' => 1800.00]);
        $cable = Material::create(['name' => 'Кабель ВВГнг', 'unit' => 'пог.м', 'price_per_unit' => 80.00]);

        // 5. Услуги
        $service1 = Service::create([
            'category_id' => $floors->id,
            'name' => 'Укладка ламината',
            'slug' => 'ukladka-laminata',
            'short_description' => 'Быстрая и качественная укладка ламината.',
            'description' => 'Подготовка основания, укладка подложки и ламината.',
            'fixed_price' => 500.00,
            'duration' => '1-2 дня',
            'is_active' => true,
        ]);
        $service1->materials()->attach($laminat->id);

        $service2 = Service::create([
            'category_id' => $floors->id,
            'name' => 'Укладка плитки',
            'slug' => 'ukladka-plitki',
            'short_description' => 'Профессиональная укладка плитки.',
            'description' => 'Укладка керамической плитки на пол.',
            'fixed_price' => 800.00,
            'duration' => '2-3 дня',
            'is_active' => true,
        ]);
        $service2->materials()->attach($tile->id);

        $service3 = Service::create([
            'category_id' => $electric->id,
            'name' => 'Разводка электрики',
            'slug' => 'razvodka-elektriki',
            'short_description' => 'Штробление стен и прокладка кабеля.',
            'description' => 'Полная замена или монтаж новой электропроводки.',
            'fixed_price' => 2000.00,
            'duration' => '3-5 дней',
            'is_active' => true,
        ]);
        $service3->materials()->attach($cable->id);

        // 6. Бригада
        $executor = Executor::create([
            'name' => 'Бригада "Мастер на час"',
            'description' => 'Опытные мастера с опытом работы более 10 лет.',
            'phone' => '+7 (999) 777-88-99',
            'email' => 'master@example.com',
            'is_active' => true,
        ]);
        $executor->categories()->attach([$floors->id, $electric->id]);

        // 7. Отзывы
        Review::create([
            'service_id' => $service1->id,
            'user_id' => 2,
            'rating' => 5,
            'text' => 'Отличная работа! Ламинат уложен быстро и качественно.',
            'is_approved' => true,
        ]);

        Review::create([
            'service_id' => $service3->id,
            'user_id' => 2,
            'rating' => 4,
            'text' => 'Электрику сделали хорошо, но немного задержались.',
            'is_approved' => true,
        ]);

        // 8. Пересчёт рейтингов
        $service1->recalculateRating();
        $service3->recalculateRating();
    }
}