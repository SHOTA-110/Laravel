<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use App\Models\Author;
use App\Models\AuthorDetail;

class AuthorsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //fakutoriによって5件の著作者を生成
        // Author::factory(5)->create();
        //fakutoriによって5件の著者詳細情報を作成
        //合わせて著者情報も5件作成される
        Authordetail::factory(5)->create();
    }
}
