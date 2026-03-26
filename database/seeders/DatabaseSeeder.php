<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
    $this->call([
        PengaduanSeeder::class,
    ]);
    
// Di dalam function run()
User::create([
    'name' => 'Administrator',
    'email' => 'admin@mail.com',
    'password' => Hash::make('password123'),
]);
}
}
