<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tree;

class TreeSeeder extends Seeder
{
    public function run(): void
    {
        Tree::factory()->count(50)->create();
    }
}
