<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create([
            'name' => 'es teh',
            'category' => 'minuman',
            'price' => 8000,
            'description' => 'es teh enak',
        ]);

        Menu::create([
            'name' => 'nasi goreng',
            'category' => 'makanan',
            'price' => 15000,
            'description' => 'nasi goreng spesial',
        ]);

        Menu::create([
            'name' => 'ayam goreng',
            'category' => 'makanan',
            'price' => 12000,
            'description' => 'ayam goreng crispy',
        ]);
    }
}
