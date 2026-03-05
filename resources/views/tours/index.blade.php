@extends('layouts.dashboard')

@section('title', 'Tours List')

@section('content')

<div class="max-w-7xl mx-auto py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Tours List</h1>
            <p class="mt-1 text-gray-600">Manage your travel experiences</p>
        </div>
        @can('create-tours')
            <a href="{{ route('tours.create') }}"
                class="inline-flex items-center px-5 py-2 bg-indigo-600 text-white font-medium rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            Add New
            </a>
        @endcan
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
        <form method="GET" action="{{ route('tours.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4 items-end">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search by name</label>
                <input type="text" name="search" id="search" value="{{ $filters['search'] ?? '' }}"
                    class="block w-full p-2.5 rounded-sm border border-gray-300 sm:text-sm"
                    placeholder="e.g. Paris Adventure">
            </div>

            <div>
                <label for="price_min" class="block text-sm font-medium text-gray-700 mb-1">Min Price</label>
                <input type="number" name="price_min" id="price_min" min="0" step="0.01"
                    value="{{ $filters['price_min'] ?? '' }}"
                    class="block w-full p-2.5 rounded-sm border border-gray-300 sm:text-sm"
                    placeholder="$0.00">
            </div>

            <div>
                <label for="price_max" class="block text-sm font-medium text-gray-700 mb-1">Max Price</label>
                <input type="number" name="price_max" id="price_max" min="0" step="0.01"
                    value="{{ $filters['price_max'] ?? '' }}"
                    class="block w-full p-2.5 rounded-sm border border-gray-300 sm:text-sm"
                    placeholder="No limit">
            </div>

            <div>
                <label for="start_from" class="block text-sm font-medium text-gray-700 mb-1">Start Date From</label>
                <input type="date" name="start_from" id="start_from"
                    value="{{ $filters['start_from'] ?? '' }}"
                    class="block w-full p-2.5 rounded-sm border border-gray-300 sm:text-sm">
            </div>

        <div class="flex flex-col">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="block w-full p-2.5 rounded-sm border border-gray-300 sm:text-sm">
                <option value="">All statuses</option>
                <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="flex items-end gap-3 lg:col-span-2 xl:col-span-1">
            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 border border-gray-300 text-white font-medium rounded-lg shadow-sm hover:bg-indigo-700 text-center">
                <span class="text-sm">Search</span>
            </button>

            <a href="{{ route('tours.index') }}"
            class="flex-1 px-5 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg shadow-sm hover:bg-gray-50 text-center">
                Reset
            </a>
        </div>
    </form>
    </div>
    <!-- Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Price</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Start Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">End Date</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($tours as $tour)
                        <tr class="hover:bg-indigo-50/40 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $tour->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 font-medium">
                                    ${{ number_format($tour->price, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{  $tour->start_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $tour->end_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($tour->status === 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ ucfirst($tour->status) }}
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2 flex-wrap">
                                    <!-- View Button -->
                                    <a href="{{ route('tours.show', $tour->id) }}"
                                    class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        </svg>
                                        
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="{{ route('tours.edit', $tour->id) }}"
                                    class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-600 rounded hover:bg-amber-200 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.062 2.062 0 1 1 2.915 2.916L7 19l-4 1 1-4 12.862-12.429z" />
                                        </svg>
                                        
                                    </a>

                                    <!-- Delete Button -->
                                    <form id="delete-form-{{ $tour->id }}" action="{{ route('tours.destroy', $tour->id) }}" 
                                        method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                                onclick="confirmDelete({{ $tour->id }})"
                                                class="px-2 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200">
                                             <svg xmlns="http://www.w3.org/2000/svg" fill="none"  viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-lg font-medium text-gray-600">No tours found</p>
                                <p class="text-sm text-gray-500">Get started by creating a new tour.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
           <div class="px-6 py-3">
                {{ $tours->links() }}
            </div>
        </div>
    </div>

</div>
@endsection

@section('script')
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This tour will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

</script>
@endsection