<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $insert = [
            ['name' => 'Food/snack'],
            ['name' => 'Drinks'],
            ['name' => 'Games'],
            ['name' => 'Gambling'],
            ['name' => 'Alcohol'],
            ['name' => 'Drugs'],
            ['name' => 'Nicotine'],

        ];

        \DB::table('categories')->insert($insert);
    }
}
