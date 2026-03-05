<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Start query
        $query = Booking::query()->with('tour'); // eager load tour

        // Filter by tour_id (exact match or name search via relation)
        if ($request->filled('search')) {
            $query->whereHas('tour', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by customer_name
        if ($request->filled('customer_id')) {
            $query->where('customer_name', 'like', '%' . $request->customer_id . '%');
        }

        // Filter by customer_email
        if ($request->filled('email')) {
            $query->where('customer_email', 'like', '%' . $request->email . '%');
        }

        // Optional: order by creation date descending
        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        // Preserve filters in pagination links
        $bookings->appends($request->all());

        // Pass filters to view for form values
        $filters = $request->only(['search', 'customer_id', 'email']);

        return view('bookings.index', compact('bookings', 'filters'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tours = Tour::active()->orderBy('name')->get();
        $header_title = 'Create Booking';
        return view('bookings.create', compact('header_title','tours'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'people_count' => 'required|integer|min:1',
        ]);

        $tour = Tour::findOrFail($request->tour_id);
        $totalPrice = $tour->price * $request->people_count;

        Booking::create([
            'tour_id' => $request->tour_id,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'people_count' => $request->people_count,
            'total_price' => $totalPrice,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $booking = Booking::with('tour')->findOrFail($id);
        $header_title = 'Booking Details';
        return view('bookings.show', compact('booking', 'header_title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $booking = Booking::with('tour')->findOrFail($id);

        $tours = Tour::active()
                    ->orderBy('name')
                    ->get();

        $header_title = 'Edit Booking';

        return view('bookings.edit', compact(
            'booking',
            'tours',
                'header_title'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'people_count' => 'required|integer|min:1',
        ]);

        $booking = Booking::findOrFail($id);

        $tour = Tour::active()->findOrFail($validated['tour_id']);

        // Auto calculate total price
        $validated['total_price'] = $tour->price * $validated['people_count'];

        $booking->update($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }

    /**
     * Display booking history (for admin).
     */
    public function history(Request $request)
    {
        $query = Booking::with('tour')->latest();

        // Optional: filter by date
        if ($request->from && $request->to) {
            $query->whereBetween('created_at', [
                $request->from,
                $request->to
            ]);
        }

        $bookings = $query->paginate(10);

        $header_title = 'Booking History';

        return view('bookings.history', compact('bookings', 'header_title'));
    }

    // == Count booking 
    public function customerHistory()
    {
        $customers = Booking::select('customer_name', 'customer_email')
            ->selectRaw('COUNT(*) as total_bookings')
            ->selectRaw('SUM(total_price) as total_spent')
            ->groupBy('customer_name', 'customer_email')
            ->orderByDesc('total_bookings')
            ->get();

        $header_title = 'Customer Booking Summary';

        return view('bookings.customer-history', compact('customers', 'header_title'));
    }
}
