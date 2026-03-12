<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Manager;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $manager = Manager::first(); 

        
        Project::create([
            'title' => 'Website Redesign',
            'manager_id' => $manager->id,
            'deadline' => Carbon::now()->subDays(5)->format('Y-m-d'), 
        ]);

        
        Project::create([
            'title' => 'Mobile App',
            'manager_id' => $manager->id,
            'deadline' => Carbon::now()->addDays(10)->format('Y-m-d'), 
        ]);
    }
}
