@extends('layouts.dashboard')

@section('title', 'Create Booking')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">New Booking</h1>

        <a href="{{ route('bookings.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition shadow-sm">
            ← Back to list
        </a>
    </div>

    <form action="{{ route('bookings.store') }}" method="POST"
          class="space-y-6 bg-white p-6 rounded-xl shadow border border-gray-200">
        @csrf

        {{-- Tour Selection --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Tour</label>
            <select name="tour_id" id="tourSelect"
                class="mt-1 block w-full rounded px-3 py-2 border
                @error('tour_id') border-red-500 @else border-gray-300 @enderror
                focus:ring-indigo-500 focus:border-indigo-500">

            <option value="">Select Tour</option>

            @foreach($tours as $tour)
                <option value="{{ $tour->id }}"
                        data-price="{{ $tour->price }}"
                        {{ old('tour_id', $booking->tour_id ?? '') == $tour->id ? 'selected' : '' }}>
                    {{ $tour->name }} (${{ number_format($tour->price, 2) }})
                </option>
            @endforeach
        </select>

            @error('tour_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Customer Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Customer Name</label>
            <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('customer_name') border-red-500 @else border-gray-300 @enderror
                   focus:ring-indigo-500 focus:border-indigo-500">

            @error('customer_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Customer Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Customer Email</label>
            <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('customer_email') border-red-500 @else border-gray-300 @enderror
                   focus:ring-indigo-500 focus:border-indigo-500">

            @error('customer_email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- People Count --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">People Count</label>
            <input type="number" name="people_count" id="peopleCount" min="1"value="{{ old('people_count', $booking->people_count ?? '') }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('people_count') border-red-500 @else border-gray-300 @enderror
                   focus:ring-indigo-500 focus:border-indigo-500">

            @error('people_count')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Total Price --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Total Price ($)</label>
            <input type="number" step="0.01" name="total_price" min="0" id="totalPrice"
                   value="{{ old('total_price', $booking->total_price ?? '') }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('total_price') border-red-500 @else border-gray-300 @enderror
                   focus:ring-indigo-500 focus:border-indigo-500">

            @error('total_price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('bookings.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                Cancel
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Create Booking
            </button>
        </div>
    </form>
</div>
@endsection
@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tourSelect = document.getElementById('tourSelect');
    const peopleCount = document.getElementById('peopleCount');
    const totalPrice = document.getElementById('totalPrice');

    function calculateTotal() {
        const selectedOption = tourSelect.options[tourSelect.selectedIndex];
        const price = selectedOption.getAttribute('data-price');
        const people = parseInt(peopleCount.value);

        if (price && people > 0) {
            totalPrice.value = (price * people).toFixed(2);
        } else {
            totalPrice.value = '';
        }
    }

    tourSelect.addEventListener('change', calculateTotal);
    peopleCount.addEventListener('input', calculateTotal);

});
</script>
@endsection