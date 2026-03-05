@extends('layouts.dashboard')

@section('title', isset($tour) ? 'Edit Tour' : 'Create Tour')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex items-center gap-3 justify-between mb-6">
        <h1 class="text-2xl font-semibold mb-6">
            {{ isset($tour) ? 'Edit Tour' : 'New Tour' }}
        </h1>
        <a href="{{ route('tours.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-gray-300 text-white rounded-lg hover:bg-gray-700 hover:border-gray-400 transition shadow-sm">
            ← Back to list
        </a>
    </div>

    {{-- Display Validation Errors --}}
    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-100 text-red-800 rounded">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($tour) ? route('tours.update', $tour->id) : route('tours.store') }}" 
          method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @if(isset($tour)) @method('PUT') @endif

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" 
                   value="{{ old('name', $tour->name ?? '') }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('name') border-red-500 @else border-gray-300 @enderror
                   focus:ring-blue-500 focus:border-blue-500">
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Tour Type --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Tour Type</label>
            <select name="type_id" required
                    class="mt-1 block w-full rounded px-3 py-2 border
                    @error('type_id') border-red-500 @else border-gray-300 @enderror
                    focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Select Type --</option>
                @foreach($tourTypes as $type)
                    <option value="{{ $type->id }}" 
                        {{ old('type_id', $tour->type_id ?? '') == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
            @error('type_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Description --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="3"
                      class="mt-1 block w-full rounded px-3 py-2 border
                      @error('description') border-red-500 @else border-gray-300 @enderror
                      focus:ring-blue-500 focus:border-blue-500">{{ old('description', $tour->description ?? '') }}</textarea>
            @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Price --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Price ($)</label>
            <input type="number" name="price" min="0" 
                   value="{{ old('price', $tour->price ?? '') }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('price') border-red-500 @else border-gray-300 @enderror
                   focus:ring-blue-500 focus:border-blue-500">
            @error('price')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Dates --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Start Date</label>
                <input type="date" name="start_date" 
                       value="{{ old('start_date', isset($tour) ? $tour->start_date->format('Y-m-d') : '') }}" required
                       class="mt-1 block w-full rounded px-3 py-2 border
                       @error('start_date') border-red-500 @else border-gray-300 @enderror
                       focus:ring-blue-500 focus:border-blue-500">
                @error('start_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">End Date</label>
                <input type="date" name="end_date" 
                       value="{{ old('end_date', isset($tour) ? $tour->end_date->format('Y-m-d') : '') }}" required
                       class="mt-1 block w-full rounded px-3 py-2 border
                       @error('end_date') border-red-500 @else border-gray-300 @enderror
                       focus:ring-blue-500 focus:border-blue-500">
                @error('end_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" required class="mt-1 block w-full rounded px-3 py-2 border
                    @error('status') border-red-500 @else border-gray-300 @enderror
                    focus:ring-blue-500 focus:border-blue-500">
                <option value="active" {{ old('status', $tour->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $tour->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-2">
            <a href="{{ route('tours.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                {{ isset($tour) ? 'Update' : 'Create' }}
            </button>
        </div>
    </form>
</div>
@endsection