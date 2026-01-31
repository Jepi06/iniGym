<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Http\Controllers\MembershipackageController;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
{
    $this->call(UserSeeder::class);
    $this->call(MembershipPackageSeeder::class);
    $this->call(MembershipSeeder::class);

}

}
