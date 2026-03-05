@extends('layouts.dashboard')

@section('title', $header_title)

@section('content')

<div class="max-w-7xl mx-auto py-8 lg:py-10">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $booking->name }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-gray-600">
                <span class="font-medium text-gray-800">${{ number_format($booking->total_price, 2) }}</span>
                <span class="text-gray-400">•</span>
                <span>{{ $booking->people_count }} {{ Str::plural('person', $booking->people_count) }}</span>
                <span class="text-gray-400">•</span>
                <span>{{ $booking->customer_name }} ({{ $booking->customer_email }})</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3">
            <a href="{{ route('bookings.index') }}"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition shadow-sm">
                ← Back to Bookings
            </a>
            {{-- @can('update bookings')
            <a href="{{ route('bookings.edit', $booking->id) }}"
               class="inline-flex items-center px-5 py-2 bg-indigo-600 text-white font-medium rounded-lg shadow-sm hover:bg-indigo-700 transition">
                Edit Booking
            </a>
            @endcan --}}
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- Booking Info -->
        <div class="p-6 lg:p-8 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Booking Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Tour </dt>
                    <dd class="text-lg font-medium text-gray-900">{{ $booking->tour->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Customer Name</dt>
                    <dd class="text-lg font-medium text-gray-900">{{ $booking->customer_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Customer Email</dt>
                    <dd class="text-lg font-medium text-gray-900">{{ $booking->customer_email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">People Count</dt>
                    <dd class="text-lg font-medium text-gray-900">{{ $booking->people_count }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Price</dt>
                    <dd class="text-lg font-bold text-gray-900">${{ number_format($booking->total_price, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Booking Date</dt>
                    <dd class="text-lg font-medium text-gray-900">{{ $booking->created_at->format('M d, Y') }}</dd>
                </div>
            </div>
        </div>

        <!-- Optional Notes / Description -->
        @if($booking->notes)
        <div class="p-6 lg:p-8 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Notes</h2>
            <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($booking->notes)) !!}
            </div>
        </div>
        @endif

        <!-- Footer Metadata -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-xs text-gray-500 flex flex-col sm:flex-row sm:justify-between gap-2">
            <div>
                Booking ID: <span class="font-mono text-gray-600">{{ $booking->id }}</span>
            </div>
            <div class="text-right">
                Created: {{ $booking->created_at->format('M d, Y') }} •
                Updated: {{ $booking->updated_at->diffForHumans() }}
            </div>
        </div>

    </div>
</div>

@endsection