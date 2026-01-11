<?php

    namespace Database\Seeders;

    use App\Models\Category;
    use App\Models\Menu;
    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Database\Seeder;
    use Illuminate\Support\Facades\File;

    class MenuSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         */
        public function run(): void
        {
            $json = File::get(database_path('data/menus.json'));
            $menusData = json_decode($json, true);

            foreach ($menusData as $item) {
                $category = Category::firstOrCreate([
                    'name' => $item['soortgerecht']
                ]);

                Menu::create([
                    'category_id' => $category->id,
                    'menunummer' => $item['menunummer'],
                    'menu_toevoeging' => $item['menu_toevoeging'] ?? null,
                    'naam' => $item['naam'],
                    'beschrijving' => $item['beschrijving'] ?? null,
                    'price' => $item['price'],
                ]);
            }
        }
    }
