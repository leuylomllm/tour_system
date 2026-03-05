@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="mx-auto">
    
        <div class="grid grid-cols-1 p-9 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            <div class="bg-white shadow rounded-lg p-8">
                <h2 class="text-gray-700 font-semibold">Total Tours</h2>
                <p class="text-3xl font-bold text-indigo-600">
                    {{ $stats['total_tours'] }}
                </p>
            </div>
        
            <div class="bg-white shadow rounded-lg p-8">
                <h2 class="text-gray-700 font-semibold">Total Bookings</h2>
                <p class="text-3xl font-bold text-green-600">
                    {{ $stats['total_bookings'] }}
                </p>
            </div>
        
            <div class="bg-white shadow rounded-lg p-8">
                <h2 class="text-gray-700 font-semibold">Total Income</h2>
                <p class="text-3xl font-bold text-yellow-600">
                    ${{ number_format($stats['total_income'], 2) }}
                </p>
            </div>
            {{-- <div class="bg-white shadow rounded-lg p-8 mb-6">
                <h2 class="text-gray-700 font-semibold mb-4">Bookings Per Month</h2>
            </div> --}}
        </div>
        <div class="bg-white shadow rounded-lg p-8 mx-8 mb-6">
             <h2 class="text-gray-700 font-semibold mb-4">Bookings Per Month</h2>
            <canvas id="bookingsChart" class="w-full h-60 p-8"></canvas>
        </div>
</div>  

@endsection
@section('script')
    <script>
    const ctx = document.getElementById('bookingsChart').getContext('2d');
    const bookingsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                @foreach(range(1,12) as $m)
                    "{{ \Carbon\Carbon::create()->month($m)->format('M') }}",
                @endforeach
            ],
            datasets: [{
                label: 'Bookings',
                data: [
                    @foreach(range(1,12) as $m)
                        {{ $bookingsPerMonth[$m] ?? 0 }},
                    @endforeach
                ],
                backgroundColor: 'rgba(79, 70, 229, 0.7)',
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection