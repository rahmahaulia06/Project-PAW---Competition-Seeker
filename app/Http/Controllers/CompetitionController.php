<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    public function index(Request $request)
    {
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

    public function show(Competition $competition)
    {
        $competition->load('category');

        return view('competitions.show', compact('competition'));
    }
    public function create()
    {
        $categories = Category::all();

        return view('admin.competitions.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'organizer' => 'required|string|max:255',
            'prize' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'deadline' => 'required|date',
            'registration_link' => 'required|url|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('competitions', 'public');
        }

        Competition::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Kompetisi berhasil ditambahkan!');
    }

    public function edit(Competition $competition)
    {
        $categories = Category::all();

        return view('admin.competitions.edit', compact(
            'competition',
            'categories'
        ));
    }
    public function update(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'organizer' => 'required|string|max:255',
            'prize' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'deadline' => 'required|date',
            'registration_link' => 'required|url|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus poster lama jika ada
            if ($competition->image) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($competition->image);
            }

            $validated['image'] = $request->file('image')
                ->store('competitions', 'public');
        }

        $competition->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Kompetisi berhasil diperbarui!');
    }

    public function destroy(Competition $competition)
    {
        if ($competition->image) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($competition->image);
        }

        $competition->savedCompetitions()->delete();

        $competition->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Kompetisi berhasil dihapus!');
    }
}
