<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Category;
use Illuminate\Http\Request;

class CompetitionController extends Controller {
    public function index(Request $request) {
        $competitions = Competition::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('name', $category);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(8)
            ->withQueryString();

        $categories = Category::all();

        return view('competitions.index', compact(
            'competitions',
            'categories'
        ));
    }

    public function show(Competition $competition) {
    $competition->load('category');

    return view('competitions.show', compact('competition'));
    }
}