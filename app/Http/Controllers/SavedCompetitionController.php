<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\SavedCompetition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedCompetitionController extends Controller
{
    // Menampilkan daftar kompetisi yang disimpan
    public function index()
    {
        $savedCompetitions = Auth::user()
            ->savedCompetitions()
            ->with('competition.category')
            ->latest()
            ->get();

        return view('saved.index', compact('savedCompetitions'));
    }

    // Menyimpan kompetisi ke bookmark
    public function store(Competition $competition)
    {
        SavedCompetition::firstOrCreate([
            'user_id' => Auth::id(),
            'competition_id' => $competition->id,
        ]);

        return redirect()->back()->with('success', 'Kompetisi berhasil disimpan!');
    }

    // Menghapus kompetisi dari bookmark
    public function destroy(SavedCompetition $savedCompetition)
    {
        if ($savedCompetition->user_id !== Auth::id()) {
            abort(403);
        }

        $savedCompetition->delete();

        return redirect()->back()->with('success', 'Kompetisi berhasil dihapus dari daftar tersimpan!');
    }
}