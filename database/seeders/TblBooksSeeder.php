<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TblBooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tbl_books')->insert([
            [
                'is_active' => 1,
                'title' => 'Saurashtra Ni Rasdhar Part 1',
                'author' => 'Jhaverchand Meghani',
                'category' => 'volume',
                'pdf_file' => '19231019-e9aa-fb10-2282-2aea4f26bcfe.pdf',
                'sell_count' => 131,
                'is_del' => 0,
                'published_at' => '1923-10-19',
                'created_at' => now(),
                'updated_at' => now(),
                'ip_address' => '103.247.54.97',
            ],
            [
                'is_active' => 1,
                'title' => 'Saurashtra Ni Rasdhar Part 2',
                'author' => 'Jhaverchand Meghani',
                'category' => 'volume',
                'pdf_file' => '19240101-44b5-5b33-1491-418e2aed5431.pdf',
                'sell_count' => 566,
                'is_del' => 0,
                'published_at' => '1924-01-01',
                'created_at' => now(),
                'updated_at' => now(),
                'ip_address' => '103.247.54.97',
            ],
            [
                'is_active' => 1,
                'title' => 'Saurashtra Ni Rasdhar Part 3',
                'author' => 'Jhaverchand Meghani',
                'category' => 'volume',
                'pdf_file' => '19250101-d100-1864-a9bd-cfcc8bc90df5.pdf',
                'sell_count' => 191,
                'is_del' => 0,
                'published_at' => '1925-01-01',
                'created_at' => now(),
                'updated_at' => now(),
                'ip_address' => '103.247.54.97',
            ],
            [
                'is_active' => 1,
                'title' => 'Saurashtra Ni Rasdhar Part 4',
                'author' => 'Jhaverchand Meghani',
                'category' => 'volume',
                'pdf_file' => '19260101-11d2-1e15-7d06-7d586f2a59cd.pdf',
                'sell_count' => 647,
                'is_del' => 0,
                'published_at' => '1926-01-01',
                'created_at' => now(),
                'updated_at' => now(),
                'ip_address' => '103.247.54.97',
            ],
            [
                'is_active' => 1,
                'title' => 'Saurashtra Ni Rasdhar Part 5',
                'author' => 'Jhaverchand Meghani',
                'category' => 'volume',
                'pdf_file' => '19270101-61a0-dcf0-1eed-49ab153b55b7.pdf',
                'sell_count' => 202,
                'is_del' => 0,
                'published_at' => '1927-01-01',
                'created_at' => now(),
                'updated_at' => now(),
                'ip_address' => '103.247.54.97',
            ],
        ]);
    }
}
