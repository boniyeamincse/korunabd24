<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_users'     => User::count(),
            'verified_users'  => User::whereNotNull('email_verified_at')->count(),
            'users_today'     => User::whereDate('created_at', today())->count(),
            'users_this_week' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        $recent_users = User::with('roles')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recent_users', 'user'));
    }
}
