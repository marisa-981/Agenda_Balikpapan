<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Location;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(['slug' => 'festival'], ['name' => 'Festival']);
        Category::updateOrCreate(['slug' => 'seminar'], ['name' => 'Seminar']);
        
        Location::updateOrCreate(['name' => 'Alun-Alun Beriman'], [
            'address' => 'Jl. Jenderal Sudirman', 
            'map_link' => ''
        ]);
        Location::updateOrCreate(['name' => 'GOR Sempaja'], [
            'address' => 'Jl. Soekarno Hatta', 
            'map_link' => ''
        ]);
    }
}