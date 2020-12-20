<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(QuestionTypeSeeder::class);
        $this->call(GenderSeeder::class);
        $this->call(AdminSeeder::class);
    }
}
