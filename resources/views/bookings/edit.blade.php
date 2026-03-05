@extends('layouts.dashboard')

@section('title', $header_title)

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Edit Booking</h1>
        <a href="{{ route('bookings.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition shadow-sm">
            ← Back to list
        </a>
    </div>

    <form action="{{ route('bookings.update', $booking->id) }}" method="POST"
        class="space-y-6 bg-white p-6 rounded-xl shadow border border-gray-200">
        @csrf
        @method('PUT')

    {{-- Tour Selection --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Tour</label>
            <select name="tour_id" id="tour_id"
                    class="mt-1 block w-full rounded px-3 py-2 border
                    @error('tour_id') border-red-500 @else border-gray-300 @enderror">
                <option value="">Select Tour</option>
                @foreach($tours as $tour)
                    <option value="{{ $tour->id }}"
                            data-price="{{ $tour->price }}"
                            {{ old('tour_id', $booking->tour_id) == $tour->id ? 'selected' : '' }}>
                        {{ $tour->name }} (${{ number_format($tour->price, 2) }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Customer Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Customer Name</label>
            <input type="text" name="customer_name"
                value="{{ old('customer_name', $booking->customer_name) }}"
                class="mt-1 block w-full rounded px-3 py-2 border border-gray-300">
        </div>

        {{-- Customer Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Customer Email</label>
            <input type="email" name="customer_email"
                value="{{ old('customer_email', $booking->customer_email) }}"
                class="mt-1 block w-full rounded px-3 py-2 border border-gray-300">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">People Count</label>
            <input type="number" name="people_count" id="people_count" min="1"
                value="{{ old('people_count', $booking->people_count) }}"
                class="mt-1 block w-full rounded px-3 py-2 border border-gray-300">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Total Price ($)</label>
            <input type="number" step="0.01" name="total_price" id="total_price"
               value="{{ old('total_price', $booking->total_price) }}"
                readonly
                class="mt-1 block w-full rounded px-3 py-2 border border-gray-100 focus:outline-none cursor-not-allowed bg-gray-100">
        </div>

    <div class="flex justify-end gap-3 pt-4">
        <a href="{{ route('bookings.index') }}"
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
            Cancel
        </a>

        <button type="submit"
                class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            Update Booking
        </button>
    </div>
</form>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tourSelect = document.getElementById('tour_id');
    const peopleCountInput = document.getElementById('people_count');
    const totalPriceInput = document.getElementById('total_price');

    function updateTotalPrice() {
        const selectedOption = tourSelect.options[tourSelect.selectedIndex];

        if (!selectedOption || !selectedOption.dataset.price) {
            totalPriceInput.value = '';
            return;
        }

        const pricePerPerson = parseFloat(selectedOption.dataset.price);
        const peopleCount = parseInt(peopleCountInput.value) || 0;

        totalPriceInput.value = (pricePerPerson * peopleCount).toFixed(2);
    }

    // Instant update
    tourSelect.addEventListener('change', updateTotalPrice);
    peopleCountInput.addEventListener('keyup', updateTotalPrice);
    peopleCountInput.addEventListener('change', updateTotalPrice);

    // Run immediately when page loads
    updateTotalPrice();
});
</script>
@endsection

