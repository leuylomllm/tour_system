<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourType;
use Illuminate\Http\Request;

class TourController extends Controller
{
     public function __construct()
    {
        $this->middleware('permission:view.tour', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-tours', ['only' => ['create', 'store']]);
        $this->middleware('permission:update-tours', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-tours', ['only' => ['destroy']]);
    }


    public function index(Request $request)
    {
        $query = Tour::query()->where('is_deleted', 0);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        if ($request->filled('start_from')) {
            $query->where('start_date', '>=', $request->start_from);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tours = $query->orderBy('start_date', 'desc')->paginate(8);
        $tours->appends($request->all());

        return view('tours.index', compact('tours'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tourTypes = TourType::where('status', 1)->get();
        return view('tours.create', compact('tourTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */ 
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type_id' => 'required|exists:tour_types,id', // match the DB column
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        Tour::create($request->all());

        return redirect()->route('tours.index')->with('success', 'Tour created successfully.');
    }

   public function show(string $id)
    {
        $tour = Tour::where('is_deleted', 0)->findOrFail($id);
        return view('tours.show', compact('tour'));
    }

    // Show Edit Form
    public function edit(string $id)
    {
        $tour = Tour::where('is_deleted', 0)->findOrFail($id);
        $tourTypes = TourType::where('status', 1)->get();
        return view('tours.edit', compact('tour', 'tourTypes'));
    }

    // Update Tour
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type_id' => 'required|exists:tour_types,id', // match the DB column
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        $tour = Tour::where('is_deleted', 0)->findOrFail($id);
        $tour->update($request->all());

        return redirect()->route('tours.index')->with('success', 'Tour updated successfully.');
    }

    // Soft Delete Tour
    public function destroy(string $id)
    {
        $tour = Tour::findOrFail($id);
        $tour->is_deleted = 1;
        $tour->save();

        return redirect()->route('tours.index')->with('success', 'Tour deleted successfully.');
    }
}
