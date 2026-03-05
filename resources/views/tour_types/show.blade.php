@extends('layouts.dashboard')

@section('title', $header_title)

@section('content')

<div class="max-w-7xl mx-auto py-8 lg:py-10">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $type->name }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-gray-600">
                {{-- <span class="font-medium text-gray-800">${{ number_format($type->price, 2) }}</span> --}}
                <span class="text-gray-400">•</span>
                
                <span class="text-gray-400">•</span>

                @if($type->status === 1)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full mr-1.5"></span>Active
                </span>
                @elseif($type->status === 0)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                    Inactive
                </span>
                @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700 border border-gray-200">
                    {{ ucfirst($type->status) }}
                </span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('tour-types.index') }}"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition shadow-sm">
                ← Back to Tour Types
            </a>
           
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Description -->
        <div class="p-6 lg:p-8 border-b border-gray-100">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Description</h2>
            <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($type->description ?? 'No description provided.')) !!}
            </div>
        </div>

        <!-- Key Info Grid -->
        {{-- <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 p-6 lg:p-8 bg-gray-50/60">
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Price</dt>
                <dd class="text-2xl font-bold text-gray-900">
                    ${{ number_format($tour->price, 2) }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Start Date</dt>
                <dd class="text-lg font-medium text-gray-900">
                    {{ $tour->start_date->format('M d, Y') }}
                </dd>
                <dd class="text-sm text-gray-600 mt-0.5">
                    {{ $tour->start_date->format('l') }}
                </dd>
            </div>

            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">End Date</dt>
                <dd class="text-lg font-medium text-gray-900">
                    {{ $tour->end_date->format('M d, Y') }}
                </dd>
                <dd class="text-sm text-gray-600 mt-0.5">
                    {{ $tour->end_date->format('l') }}
                </dd>
            </div>
        </div> --}}

        <!-- Footer metadata -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-xs text-gray-500 flex flex-col sm:flex-row sm:justify-between gap-2">
            <div>
                Tour Type ID: <span class="font-mono text-gray-600">{{ $type->id }}</span>
            </div>
            <div class="text-right">
                Created: {{ $type->created_at->format('M d, Y') }} •
                Updated: {{ $type->updated_at->diffForHumans() }}
            </div>
        </div>

    </div>

</div>

@endsection