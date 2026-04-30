<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Электроника', 'description' => 'Смартфоны, планшеты, ноутбуки и аксессуары'],
            ['name' => 'Одежда', 'description' => 'Мужская и женская одежда'],
            ['name' => 'Книги', 'description' => 'Художественная и техническая литература'],
            ['name' => 'Спорт', 'description' => 'Спортивные товары и инвентарь'],
            ['name' => 'Дом и сад', 'description' => 'Товары для дома и сада'],
            ['name' => 'Игрушки', 'description' => 'Детские игрушки и игры'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
