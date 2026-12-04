<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Competition;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCompetitions = Competition::count();
        $totalCategories = Category::count();

        $totalUsers = \App\Models\User::where('role', 'user')->count();

        $latestCompetitions = Competition::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCompetitions',
            'totalCategories',
            'totalUsers',
            'latestCompetitions'
        ));
    }
}
