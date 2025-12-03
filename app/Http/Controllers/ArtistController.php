<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::orderBy('name')->get();
        return view('artists.index', compact('artists'));
    }

    public function create()
    {
        return view('artists.create');
    }

    public function store(Request $request)
    {
        Artist::create($request->only(['name', 'genre']));
        return redirect()->route('artists.index');
    }

    public function show(string $id)
    {
        $artist = Artist::findOrFail($id);
        return view('artists.show', compact('artist'));
    }

    public function edit(string $id)
    {
        $artist = Artist::findOrFail($id);
        return view('artists.edit', compact('artist'));
    }

    public function update(Request $request, string $id)
    {
        $artist = Artist::findOrFail($id);
        $artist->update($request->only(['name', 'genre']));
        return redirect()->route('artists.index');
    }

    public function destroy(string $id)
    {
        $artist = Artist::findOrFail($id);
        $artist->delete();
        return redirect()->route('artists.index');
    }
}
