<?php

use Illuminate\Database\Seeder;
use App\Models\QuestionTypes;

class QuestionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = ['Polar Question', 'Multiple Choice Question','Multiple Answer Question'];

        foreach ($types as $type) {
            QuestionTypes::create([
                'name' => $type
            ]);
        }
    }
}
