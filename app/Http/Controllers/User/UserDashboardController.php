<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
{
    $user = auth()->user();
    $membership = $user->membership;

    // 🔥 CEK DULU
    if (!$membership) {
        return view('user.dashboard', [
            'user' => $user,
            'membership' => null,
            'sisaHari' => null,
            'hampirHabis' => false,
        ]);
    }

    $sisaHari = now()->diffInDays($membership->end_date, false);
    $hampirHabis = $sisaHari <= 7;

    return view('user.dashboard', compact(
        'user',
        'membership',
        'sisaHari',
        'hampirHabis'
    ));
}

}
