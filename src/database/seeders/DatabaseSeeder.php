<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
            // カテゴリーを先に作成
    $this->call(CategoriesTableSeeder::class);

    // Contactのダミーデータを35件作成
    \App\Models\Contact::factory(35)->create();

    }
}
