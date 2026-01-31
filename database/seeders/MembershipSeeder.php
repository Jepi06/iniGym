<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Membership;
use App\Models\MembershipPackage;
use App\Models\User;
use Carbon\Carbon;

class MembershipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
    $package = MembershipPackage::where('name', 'Pelajar 3 Bulan')->first();

    Membership::create([
        'user_id' => $user->id,
        'membership_package_id' => $package->id,
        'start_date' => now()->subDays(5),
        'end_date' => now()->addMonths($package->duration_month),
        'status' => 'active'
    ]);
    }
}
