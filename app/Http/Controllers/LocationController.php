<?php

namespace App\Http\Controllers;

use App\Enums\LocationType;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array($request->input('per_page'), [10, 25, 50, 100]) ? $request->input('per_page') : 15;
        $locations = Location::with('parent')
            ->withCount('facilities')
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();

        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        $parents = Location::whereIn('type', ['building', 'floor'])
            ->orderBy('code')
            ->get();
        $types = LocationType::cases();

        return view('locations.create', compact('parents', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:locations,code',
            'type' => 'required|in:building,floor,room,area',
            'parent_id' => 'nullable|exists:locations,id',
            'description' => 'nullable|string',
        ]);

        Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Location added successfully.');
    }

    public function edit(Location $location)
    {
        $parents = Location::whereIn('type', ['building', 'floor'])
            ->where('id', '!=', $location->id)
            ->orderBy('code')
            ->get();
        $types = LocationType::cases();

        return view('locations.edit', compact('location', 'parents', 'types'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:locations,code,' . $location->id,
            'type' => 'required|in:building,floor,room,area',
            'parent_id' => 'nullable|exists:locations,id',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        if ($location->facilities()->count() > 0) {
            return back()->with('error', 'Location cannot be deleted because it still has facilities.');
        }

        if ($location->children()->count() > 0) {
            return back()->with('error', 'Location cannot be deleted because it still has sub-locations.');
        }

        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', 'Location deleted successfully.');
    }
}
