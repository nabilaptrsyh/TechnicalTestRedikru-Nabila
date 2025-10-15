<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $now = now();


        $rows = [];
        for ($i = 0; $i < 100; $i++) {
            $rows[] = [
                'name' => ucfirst($faker->words(3, true)),
                'description' => $faker->paragraphs(2, true),
                'image' => $faker->imageUrl(400, 300, 'products', true, 'Product'),
                'price' => $faker->numberBetween(10000, 1000000),
                'stock' => $faker->numberBetween(0, 100),
            ];
        }

        // Use chunked insert for safety on large datasets
        foreach (array_chunk($rows, 25) as $chunk) {
            DB::table('products')->insert($chunk);
        }
    }
}
