<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Color;
use App\Models\Media;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $colors = Color::all();
        $sizes = Size::all();
        $categories = Category::all();

        for ($i = 1; $i <= rand(50, 120); $i++) {
            $product = Product::factory()->create([
                'code' => 1000000 + $i
            ]);

            for ($j = 0; $j < 4; $j++) {
                $media = Media::factory()->create();
                $product->medias()->attach($media);
            }
            $colors = Color::all();
            $product->colors()->attach($colors->random(3));

            $sizes = Size::all();

            foreach ($sizes->random(4) as $key => $size) {
                $price = $key == 0 ? 0 : rand(5, 10);

                $product->sizes()->attach($size, [
                    'price' => $price
                ]);
            }

            $categories = Category::all();
            $product->categories()->attach($categories->random(3));
        }
    }
}
