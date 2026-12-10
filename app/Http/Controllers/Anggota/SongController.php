<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SongController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $origin = $request->string('origin')->trim()->value();
        $difficulty = $request->string('difficulty')->trim()->value();
        $difficulties = [
            'beginner' => 'Pemula',
            'intermediate' => 'Menengah',
            'advanced' => 'Lanjutan',
        ];

        $songs = Song::withCount('materials')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($origin !== '', fn ($query) => $query->where('origin', $origin))
            ->when(isset($difficulties[$difficulty]), fn ($query) => $query->where('difficulty', $difficulty))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $origins = Song::query()
            ->whereNotNull('origin')
            ->where('origin', '<>', '')
            ->distinct()
            ->orderBy('origin')
            ->pluck('origin');

        return view('anggota.songs.index', compact('songs', 'search', 'origin', 'difficulty', 'origins', 'difficulties'));
    }

    public function show(Song $song): View
    {
        $song->load('materials');

        return view('anggota.songs.show', compact('song'));
    }
}
