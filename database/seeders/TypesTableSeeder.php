<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'Front end',
            'Back end',
            'Full stack',
            'Web design',
            'Graphic design'
        ];
        
        foreach ($types as $type) {

            $newType = new Type();

            $newType->name = $type;

            $newType->save();

        };

    }
}
