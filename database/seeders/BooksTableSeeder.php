<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BooksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       DB::table('books')->insert([
    [
        'title' => 'The Great Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'published_year' => 1925,
        'genre' => 'Novel',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'title' => 'Harry Potter',
        'author' => 'J.K Rowling',
        'published_year' => 2001,
        'genre' => 'Fantasy',
        'created_at' => now(),
        'updated_at' => now(),
    ]
]);

    }
}
