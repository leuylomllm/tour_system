@extends('layouts.dashboard')

@section('title', 'Give Permissions')

@section('content')

    <div class="max-w-7xl mx-auto py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">
                Give Permissions to:
                <span class="text-indigo-600">{{ $role->name }}</span>
            </h1>
            <a href="{{ route('roles.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition shadow-sm">
                ← Back to list
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 p-4 mb-4 rounded">
                @foreach ($errors->all() as $error)
                    <p class="text-red-600">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ url('roles/'.$role->id.'/give-permissions') }}">
                @csrf
                @method('PUT')
                <div class="mb-4 flex items-center space-x-2">
                    <input type="checkbox" id="select-all" class="rounded border-gray-300 text-indigo-600">
                    <label for="select-all" class="font-medium text-gray-800">Select All Permissions</label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    @foreach($permissions as $permission)
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                class="permission-checkbox rounded border-gray-300 text-indigo-600"
                                {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                            <label class="text-gray-700">{{ $permission->name }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Update Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
@section('script')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.permission-checkbox');

        const originalStates = Array.from(checkboxes).map(cb => cb.checked);

        // Initialize select-all if all are checked
        selectAll.checked = Array.from(checkboxes).every(cb => cb.checked);

        // When Select All changes
        selectAll.addEventListener('change', function () {
            if (this.checked) {
                // Check all
                checkboxes.forEach(cb => cb.checked = true);
            } else {
                // Restore original states
                checkboxes.forEach((cb, index) => cb.checked = originalStates[index]);
            }
        });

        // Update select-all when individual checkboxes are changed
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                selectAll.checked = Array.from(checkboxes).every(cb => cb.checked);
            });
        });
    });
</script>
@endsection