<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Membership;
use App\Models\MembershipPackage;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUser' => User::count(),

            'membershipAktif' => Membership::where('status', 'active')->count(),

            'membershipExpired' => Membership::where('status', 'expired')->count(),

            'totalPackage' => MembershipPackage::where('is_active', true)->count(),
        ]);
    }
}
