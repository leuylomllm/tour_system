@extends('layouts.dashboard')

@section('title', 'Edit User')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Edit User</h1>
        <a href="{{ route('users.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition shadow-sm">
            ← Back to list
        </a>
    </div>

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('name') border-red-500 @else border-gray-300 @enderror
                   focus:ring-indigo-500 focus:border-indigo-500">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('email') border-red-500 @else border-gray-300 @enderror
                   focus:ring-indigo-500 focus:border-indigo-500">
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Password <small>(leave blank to keep current)</small></label>
            <input type="password" name="password"
                   class="mt-1 block w-full rounded px-3 py-2 border
                   @error('password') border-red-500 @else border-gray-300 @enderror
                   focus:ring-indigo-500 focus:border-indigo-500">
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation"
                   class="mt-1 block w-full rounded px-3 py-2 border border-gray-300
                   focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Role</label>
            <select name="role" required
                    class="mt-1 block w-full rounded px-3 py-2 border
                    @error('role') border-red-500 @else border-gray-300 @enderror
                    focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Select Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}"
                        {{ old('role', $user->roles->first()?->name) == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-2 pt-4">
            <a href="{{ route('users.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                Cancel
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Update User
            </button>
        </div>
    </form>
</div>
@endsection