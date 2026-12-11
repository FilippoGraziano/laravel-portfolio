<?php

namespace Database\Seeders;

use App\Models\Project;
use Faker\Generator as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        
        for ($i = 0; $i < 3; $i++) {

            $periods = [
                '1 months',
                '2 months',
                '3 months',
                '4 months',
                '5 months',
                '6 months',
                '7 months',
                '8 months',
                '1 year'
            ];

            $newProject = new Project();

            $newProject->name = $faker->company();

            $newProject->type = $faker->firstName();

            if (mt_rand(0,1) == 1) {
                $newProject->client = $faker->name();
            }

            $newProject->in_progress = $faker->boolean();
            if (!$newProject->in_progress) {
                $newProject->period = $faker->randomElement($periods);
            }
            
            $newProject->summary = $faker->paragraph();

            $newProject->save();

        }

    }
}
