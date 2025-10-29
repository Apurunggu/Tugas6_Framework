<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('authors')->insert([
            ['name' => 'Tere Liye', 'bio' => 'Penulis novel terkenal asal Indonesia.'],
            ['name' => 'Andrea Hirata', 'bio' => 'Penulis Laskar Pelangi.'],
            ['name' => 'J.K. Rowling', 'bio' => 'Penulis seri Harry Potter dari Inggris.'],
            ['name' => 'George Orwell', 'bio' => 'Penulis 1984 dan Animal Farm.'],
            ['name' => 'Ernest Hemingway', 'bio' => 'Penulis pemenang Nobel asal Amerika Serikat.'],
        ]);
    }
}
