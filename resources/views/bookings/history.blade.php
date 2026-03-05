@extends('layouts.dashboard')
@section('title', $header_title)

@push('styles')

<style>
    .bh-page { background: #f0eff8; min-height: 100vh; }

    /* Staggered row entrance */
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .row-animate { animation: slideUp 0.3s ease both; }
    .row-animate:nth-child(1)  { animation-delay: .04s }
    .row-animate:nth-child(2)  { animation-delay: .08s }
    .row-animate:nth-child(3)  { animation-delay: .12s }
    .row-animate:nth-child(4)  { animation-delay: .16s }
    .row-animate:nth-child(5)  { animation-delay: .20s }
    .row-animate:nth-child(6)  { animation-delay: .24s }
    .row-animate:nth-child(7)  { animation-delay: .28s }
    .row-animate:nth-child(8)  { animation-delay: .32s }
    .row-animate:nth-child(9)  { animation-delay: .36s }
    .row-animate:nth-child(10) { animation-delay: .40s }

    /* Page fade-in */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .fade-in { animation: fadeIn 0.45s ease both; }

    /* Date input calendar icon colour */
    input[type="date"]::-webkit-calendar-picker-indicator {
        opacity: 0.4;
        cursor: pointer;
    }

    /* Price font */
    .price-val {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem;
        color: #16a34a;
    }

    /* Hover row transition */
    .booking-row { transition: background 0.15s; }
    .booking-row:hover { background: #f5f3ff; }

    /* Stat card accent bar */
    .stat-card::before {
        content: '';
        display: block;
        height: 3px;
        border-radius: 99px;
        margin-bottom: 1rem;
    }
    .stat-card-revenue::before  { background: linear-gradient(90deg, #6d28d9, #a78bfa); }
    .stat-card-bookings::before { background: linear-gradient(90deg, #0891b2, #67e8f9); }
    .stat-card-guests::before   { background: linear-gradient(90deg, #d97706, #fcd34d); }

    /* Filter pill focus glow */
    .filter-date:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(109,40,217,0.15);
        border-color: #7c3aed;
    }
</style>
@endpush

@section('content')
<div class="bh-page px-4 py-10 sm:px-6 lg:px-10">
<div class="max-w-7xl mx-auto fade-in">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
        <div>
            
            <h1 class="text-4xl font-semibold text-gray-900">
                Booking <em class="not-italic text-violet-600">History</em>
            </h1>
        </div>
        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-400 bg-white border border-gray-200 rounded-full px-3 py-1.5 shadow-sm">
            <svg class="w-3.5 h-3.5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            {{ $bookings->total() }} records total
        </span>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="stat-card stat-card-revenue bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-1">Total Revenue</p>
            <p class="text-3xl font-semibold text-gray-900" >
                ${{ number_format($bookings->sum('total_price'), 0) }}
            </p>
            <p class="text-xs text-gray-400 mt-1">across all results</p>
        </div>

        <div class="stat-card stat-card-bookings bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-1">Total Bookings</p>
            <p class="text-3xl font-semibold text-gray-900">
                {{ number_format($bookings->total()) }}
            </p>
            <p class="text-xs text-gray-400 mt-1">records found</p>
        </div>

        <div class="stat-card stat-card-guests bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-1">Total Guests</p>
            <p class="text-3xl font-semibold text-gray-900">
                {{ number_format($bookings->sum('people_count')) }}
            </p>
            {{-- <p class="text-xs text-gray-400 mt-1">people booked</p> --}}
        </div>

    </div>

    {{-- ── Filter Bar ── --}}
    <form method="GET">
        <div class="flex flex-wrap items-center gap-3 bg-white rounded-2xl border border-gray-100 shadow-sm px-4 py-3 mb-6">
            <span class="text-xs font-semibold tracking-widest text-gray-400 uppercase pr-3 border-r border-gray-100 whitespace-nowrap">
                Filter by date
            </span>

            <div class="flex items-center gap-2 flex-1 min-w-0">
                <div class="relative flex-1 min-w-[140px]">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </span>
                    <input type="date" name="from" value="{{ request('from') }}"
                        class="filter-date w-full pl-9 pr-3 py-2 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-xl transition">
                </div>

                <span class="text-gray-300 text-sm font-light">→</span>

                <div class="relative flex-1 min-w-[140px]">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </span>
                    <input type="date" name="to" value="{{ request('to') }}"
                        class="filter-date w-full pl-9 pr-3 py-2 text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-xl transition">
                </div>
            </div>

            <div class="flex items-center gap-2 ml-auto">
                @if(request('from') || request('to'))
                <a href="{{ url()->current() }}"
                   class="text-xs font-medium text-gray-400 hover:text-gray-600 border border-gray-200 rounded-xl px-3 py-2 transition hover:border-gray-300">
                    Clear
                </a>
                @endif
                <button type="submit"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-violet-600 hover:bg-violet-700 active:bg-violet-800 rounded-xl px-4 py-2 transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 010 2H4a1 1 0 01-1-1zm3 5h12M7 14h10M9 19h6"/>
                    </svg>
                    Apply Filter
                </button>
            </div>
        </div>
    </form>

    {{-- ── Table ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-6 py-4 text-left text-xs font-semibold tracking-widest text-gray-400 uppercase">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold tracking-widest text-gray-400 uppercase">Tour</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold tracking-widest text-gray-400 uppercase">Customer</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold tracking-widest text-gray-400 uppercase">Guests</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold tracking-widest text-gray-400 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($bookings as $booking)
                    <tr class="booking-row row-animate">

                        {{-- Date --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-violet-50 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-sm font-bold text-violet-700 leading-none">{{ $booking->created_at->format('d') }}</span>
                                    <span class="text-[9px] font-semibold text-violet-400 uppercase tracking-wider">{{ $booking->created_at->format('M') }}</span>
                                </div>
                                <span class="text-xs text-gray-400">{{ $booking->created_at->format('Y') }}</span>
                            </div>
                        </td>

                        {{-- Tour --}}
                        <td class="px-6 py-4 max-w-[200px]">
                            <span class="font-medium text-gray-800 block truncate">{{ $booking->tour->name ?? 'N/A' }}</span>
                            <span class="inline-block mt-1 text-[10px] font-semibold tracking-wide text-violet-500 bg-violet-50 rounded-md px-1.5 py-0.5 uppercase">Tour</span>
                        </td>

                        {{-- Customer --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-400 to-indigo-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ strtoupper(substr($booking->customer_name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800 leading-snug">{{ $booking->customer_name }}</p>
                                    <p class="text-xs text-gray-400 leading-snug">{{ $booking->customer_email }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Guests --}}
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full px-3 py-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                </svg>
                                {{ $booking->people_count }}
                            </span>
                        </td>

                        {{-- Total --}}
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <span class="price-val">${{ number_format($booking->total_price, 2) }}</span>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center">
                                    <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <p class="font-semibold text-gray-500" style="font-family:'Playfair Display',serif;">No bookings found</p>
                                <p class="text-xs text-gray-400">Try adjusting the date range above.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Table footer with pagination --}}
        @if($bookings->hasPages())
        <div class="px-6 py-4 border-t border-gray-50 flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-gray-400">
                Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }} results
            </p>
            {{ $bookings->links() }}
        </div>
        @endif
    </div>

</div>
</div>
@endsection