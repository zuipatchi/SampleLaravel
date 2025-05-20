<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class mst_CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mst_category')->insert([
            ['name' => '勉強', 'created_at' => now(), 'updated_at' => now()],
            ['name' => '趣味' , 'created_at' => now(), 'updated_at' => now()],
            ['name' => '仕事', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'その他' , 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
