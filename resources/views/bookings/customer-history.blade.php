@extends('layouts.dashboard')

@section('title', $header_title)

@section('content')
<div class="max-w-7xl mx-auto py-8">

    <h1 class="text-2xl font-semibold mb-6">Customer Booking Summary</h1>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Total Bookings</th>
                    <th class="px-6 py-3">Total Spent ($)</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($customers as $customer)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">
                        {{ $customer->customer_name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $customer->customer_email }}
                    </td>
                    <td class="px-6 py-4 text-indigo-600 font-semibold">
                        {{ $customer->total_bookings }}
                    </td>
                    <td class="px-6 py-4 text-green-600 font-semibold">
                        ${{ number_format($customer->total_spent, 2) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-6 text-gray-500">
                        No customer data found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection