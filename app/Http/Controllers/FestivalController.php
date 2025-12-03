<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Festival;
use App\Models\Location;
use App\Models\Artist;

class FestivalController extends Controller
{
    public function index()
    {
        $festivals = Festival::with('location')->orderBy('start_date')->get();
        return view('festivals.index', compact('festivals'));
    }

    public function create()
    {
        $locations = Location::all();
        return view('festivals.create', compact('locations'));
    }

    public function store(Request $request)
    {
        Festival::create($request->only(['name','start_date','end_date','ticket_price','location_id']));
        return redirect()->route('festivals.index');
    }

    public function show(string $id)
    {
        $festival = Festival::with('location','artists')->findOrFail($id);
        $artists = Artist::all();
        return view('festivals.show', compact('festival','artists'));
    }

    public function edit(string $id)
    {
        $festival = Festival::findOrFail($id);
        $locations = Location::all();
        return view('festivals.edit', compact('festival','locations'));
    }

    public function update(Request $request, string $id)
    {
        $festival = Festival::findOrFail($id);
        $festival->update($request->only(['name','start_date','end_date','ticket_price','location_id']));
        return redirect()->route('festivals.index');
    }

    public function destroy(string $id)
    {
        Festival::findOrFail($id)->delete();
        return redirect()->route('festivals.index');
    }


    public function attachArtist(Request $request, string $id)
    {
        $festival = Festival::findOrFail($id);

        if ($request->artist_id) {
            $festival->artists()->syncWithoutDetaching([$request->artist_id]);
        } elseif ($request->artist_name) {
            $artist = Artist::create([
                'name' => $request->artist_name,
                'genre' => $request->artist_genre
            ]);
            $festival->artists()->attach($artist->id);
        }

        return redirect()->route('festivals.show', $festival);
    }

    public function detachArtist(string $festival_id, string $artist_id)
    {
        Festival::findOrFail($festival_id)->artists()->detach($artist_id);
        return redirect()->route('festivals.show', $festival_id);
    }
}
