@extends('layouts.dashboard')

@section('title', $header_title)

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Edit Permission</h1>

    <form action="{{ route('permissions.update', $permission->id) }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700">Permission Name</label>
            <input type="text" name="name" value="{{ old('name', $permission->name) }}"
                   class="mt-1 block w-full rounded px-3 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror focus:ring-indigo-500 focus:border-indigo-500">
            @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
            Update Permission
        </button>
    </form>
</div>
@endsection