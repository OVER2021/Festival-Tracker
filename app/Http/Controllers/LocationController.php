<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('name')->get();
        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        Location::create($request->only(['name','address','city','country']));
        return redirect()->route('locations.index');
    }

    public function show(string $id)
    {
        $location = Location::findOrFail($id);
        return view('locations.show', compact('location'));
    }

    public function edit(string $id)
    {
        $location = Location::findOrFail($id);
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, string $id)
    {
        $location = Location::findOrFail($id);
        $location->update($request->only(['name','address','city','country']));
        return redirect()->route('locations.index');
    }

    public function destroy(string $id)
    {
        $location = Location::findOrFail($id);
        $location->delete();
        return redirect()->route('locations.index');
    }
}
