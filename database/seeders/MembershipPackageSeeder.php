<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MembershipPackage;

class MembershipPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            // PELAJAR
            ['Pelajar 1 Bulan', 'pelajar', 1, 100000],
            ['Pelajar 3 Bulan', 'pelajar', 3, 300000],
            ['Pelajar 6 Bulan', 'pelajar', 6, 550000],
            ['Pelajar 12 Bulan', 'pelajar', 12, 1000000],

            // REGULER
            ['Reguler 1 Bulan', 'reguler', 1, 150000],
            ['Reguler 3 Bulan', 'reguler', 3, 400000],
            ['Reguler 6 Bulan', 'reguler', 6, 750000],
            ['Reguler 12 Bulan', 'reguler', 12, 1400000],
        ];

        foreach ($packages as $p) {
            MembershipPackage::create([
                'name' => $p[0],
                'member_type' => $p[1],
                'duration_month' => $p[2],
                'price' => $p[3],
            ]);
        }
    }
}
