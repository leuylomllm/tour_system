<?php

namespace App\Http\Controllers;

use App\Models\TourType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $types = TourType::latest()->paginate(10);

        return view('tour_types.index', compact('types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $header_title = 'Create Tour Type';
        $tourType = null; // optional, makes Blade happy
        return view('tour_types.create-edit', compact('tourType', 'header_title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:tour_types,name',
            'description' => 'nullable|string',
            'status' => 'required|boolean'
        ]);

        $data['slug'] = Str::slug($request->name);

        TourType::create($data);

        return redirect()
            ->route('tour-types.index')
            ->with('success', 'Tour Type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $type = TourType::findOrFail($id);
        $header_title = 'View Tour Type';

        return view('tour_types.show', compact('type', 'header_title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // TourTypeController.php
    public function edit(string $id)
    {
        $tourType = TourType::findOrFail($id); // use the same variable name as Blade
        $header_title = 'Edit Tour Type';
        return view('tour_types.create-edit', compact('tourType', 'header_title'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
    {
        $type = TourType::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:tour_types,name,' . $id,
            'description' => 'nullable|string',
            'status' => 'required|boolean'
        ]);

        $data['slug'] = Str::slug($request->name);

        $type->update($data);

        return redirect()
            ->route('tour-types.index')
            ->with('success', 'Tour Type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $type = TourType::findOrFail($id);
        $type->delete();

        return redirect()
            ->route('tour-types.index')
            ->with('success', 'Tour Type deleted successfully.');
    }
}
