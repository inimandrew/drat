<?php

use Illuminate\Database\Seeder;
use App\Models\Admin;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        return Admin::create([
            'firstname' => 'Andrew',
            'lastname' => 'Inim',
            'email' => 'grapheneee@gmail.com',
            'password' => Hash::make('polinium')
        ]);
    }
}
