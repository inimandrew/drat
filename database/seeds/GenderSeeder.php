<?php

use Illuminate\Database\Seeder;
use App\Models\Genders;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $genders = ['Male', 'Female', 'Others'];

        foreach ($genders as $gender) {
            Genders::create([
                'name' => $gender
            ]);
         }
    }
}
