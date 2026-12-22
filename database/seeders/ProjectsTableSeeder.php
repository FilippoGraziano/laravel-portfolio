<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Technology;
use Faker\Generator as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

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
            $newProject->type_id = rand(1, 5);

            if (mt_rand(0, 1) == 1) {
                $newProject->client = $faker->name();
            }

            $newProject->in_progress = $faker->boolean();
            $newProject->period = $faker->randomElement($periods);
            $newProject->summary = $faker->paragraph();

            $newProject->save();

            // add random technologies on projects
            $randomIteration = rand(1, 5);
            $technologies = Technology::all();
            $technologiesAttached = [];
            for ($j = 0; $j < $randomIteration; $j++) {

                $technology = $technologies->random();

                if (!in_array($technology->id, $technologiesAttached)) {

                    $newProject->technologies()->attach($technology->id);
                    $technologiesAttached[] =  $technology->id;

                } else continue;
            }
        }
    }
}
