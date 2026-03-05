@extends('layouts.dashboard')

@section('title', isset($tourType) ? 'Edit Tour Type' : 'Create Tour Type')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    
    <div class="flex items-center gap-3 justify-between mb-6">
        <h1 class="text-2xl font-semibold mb-6">
            {{ isset($tourType) ? 'Edit Tour Type' : 'New Tour Type' }}
        </h1>
        <a href="{{ route('tour-types.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-gray-300 text-white rounded-lg hover:bg-gray-700 hover:border-gray-400 transition shadow-sm">
            ← Back to list
        </a>
    </div>

    <form action="{{ isset($tourType) ? route('tour-types.update', $tourType->id) : route('tour-types.store') }}" 
          method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @if(isset($tourType))
            @method('PUT')
        @endif

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" 
                   value="{{ old('name', $tourType->name ?? '') }}"
                   class="mt-1 block w-full rounded px-3 py-2 border 
                   @error('name') border-red-500 @else border-gray-300 @enderror
                   focus:ring-blue-500 focus:border-blue-500">

            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        {{-- Slug --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Slug</label>
            <input type="text" name="slug" 
                value="{{ old('slug', $tourType->slug ?? '') }}"
                placeholder="e.g., adventure-tour"
                class="mt-1 block w-full rounded px-3 py-2 border 
                @error('slug') border-red-500 @else border-gray-300 @enderror
                focus:ring-blue-500 focus:border-blue-500">

            @error('slug')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" rows="3" 
                      class="mt-1 block w-full rounded px-3 py-2 border 
                      @error('description') border-red-500 @else border-gray-300 @enderror
                      focus:ring-blue-500 focus:border-blue-500">{{ old('description', $tourType->description ?? '') }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        
        {{-- Status --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" required
                    class="mt-1 block w-full rounded px-3 py-2 border 
                    @error('status') border-red-500 @else border-gray-300 @enderror
                    focus:ring-blue-500 focus:border-blue-500">
                <option value="1" {{ old('status', $tourType->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('status', $tourType->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
            </select>

            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-2">
            <a href="{{ route('tour-types.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                Cancel
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                {{ isset($tourType) ? 'Update' : 'Create' }}
            </button>
        </div>
    </form>
</div>
@endsection