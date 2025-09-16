<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::create(['content' => '商品について']);
        Category::create(['content' => 'サービスについて']);
        Category::create(['content' => 'その他']);
    }
}
