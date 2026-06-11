<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (User::where('email', 'sanjanihabib@gmail.com')->doesntExist()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'sanjanihabib@gmail.com',
                'password' => bcrypt('Komarii'),
            ]);
        }
    }
}
