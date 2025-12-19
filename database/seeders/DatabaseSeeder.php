<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public $categories = [
        'azione',
        'avventura',
        'corse',
        'di ruolo',
        'fantasy',
        'enigmi',
        'sopravvivenza',
        'sparatutto',
        'strategia'
    ];

    public function run(): void
    {
        foreach ($this->categories as $category) {
            Category::create([
                'name' => $category
            ]);
        }
    }
}
