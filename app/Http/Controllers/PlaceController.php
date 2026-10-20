<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    // Display all places and search places
    public function index(Request $request)
    {
        $search = $request->search;

        if ($search) {
            $places = Place::where('name', 'like', "%$search%")
                ->orWhere('location', 'like', "%$search%")
                ->get();
        } else {
            $places = Place::all();
        }

        return view('places.index', compact('places', 'search'));
    }

    // Show the form to add a place
    public function create()
    {
        return view('places.create');
    }


    // Save a new place
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'location' => 'required',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        Place::create([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

    return redirect('/places');
}


    // Display the admin dashboard
    public function dashboard()
    {
        $totalPlaces = Place::count();

        $places = Place::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalPlaces', 'places'));
    }

    // Delete a place
    public function destroy($id)
    {
        $place = Place::findOrFail($id);

        $place->delete();

        return redirect('/places');
    }

    // Show the edit form
    public function edit($id)
    {
        $place = Place::findOrFail($id);

        return view('places.edit', compact('place'));
    }

    
    // Update a place
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'location' => 'required',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $place = Place::findOrFail($id);

        $place->update([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect('/places');
    }

}
