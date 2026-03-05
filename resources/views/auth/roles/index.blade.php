@extends('layouts.dashboard')

@section('title', $header_title)

@section('content')

<div class="max-w-7xl mx-auto py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Role List</h1>
            <p class="mt-1 text-gray-600">Manage your roles</p>
        </div>

        <a href="{{ route('roles.create') }}"
           class="inline-flex items-center px-5 py-2 bg-indigo-600 text-white font-medium rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New
        </a>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Role Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Guard Name</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Created Date</th>
                        <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($roles as $role)
                        <tr class="hover:bg-indigo-50/40 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $role->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $role->guard_name }}
                            </td>
                           
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $role->created_at->format('M d, Y') }}
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2 flex-wrap">
                                     <a href="{{ url('roles/'.$role->id.'/give-permissions') }}"
                                        class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-600 rounded hover:bg-green-200 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                                        </svg>
                                        
                                    </a>
                                    <!-- View Button -->
                                    <a href="javascript:void(0);"
                                        class="view-role-btn inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200 transition-colors"
                                        data-name="{{ $role->name }}"
                                        data-created="{{ $role->created_at->format('M d, Y') }}"
                                        data-permissions='@json($role->permissions->pluck("name"))'>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178a1.012 1.012 0 010 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </a>
                                  

                                    <!-- Edit Button -->
                                    <a href="{{ route('roles.edit', $role->id) }}"
                                        class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-600 rounded hover:bg-amber-200 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.062 2.062 0 1 1 2.915 2.916L7 19l-4 1 1-4 12.862-12.429z" />
                                        </svg>
                                        
                                    </a>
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
                {{ $roles->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
<!-- Role Modal -->
<div class="fixed inset-0 z-[100] hidden" id="roleModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <!-- Backdrop -->
    <div id="roleModalBackdrop" class="absolute inset-0 bg-gray-500/75 opacity-0 transition-opacity duration-300 ease-out"></div>

    <!-- Centering trick -->
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div id="roleModalPanel" class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl
                    transform transition-all duration-300 ease-out
                    opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95
                    sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 id="modalTitle" class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            Role Details
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Role Name</label>
                                <p id="modalRoleName" class="mt-1 text-sm text-gray-600 bg-gray-50 p-2 rounded">
                                    N/A
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Created Date</label>
                                <p id="modalRoleCreated" class="mt-1 text-sm text-gray-600 bg-gray-50 p-2 rounded">
                                    N/A
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Permissions</label>
                                <div id="modalRolePermissions" class="mt-1 grid grid-cols-2 md:grid-cols-3 gap-2 p-2 bg-gray-50 rounded">
                                    <!-- Checkboxes will be injected here -->
                                    N/A
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button"
                        onclick="closeRoleModal()"
                        class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors duration-150">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@section('script')
    <script>
        document.querySelectorAll('.view-role-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const name = this.dataset.name || 'N/A';
                const created = this.dataset.created || 'N/A';
                const permissions = JSON.parse(this.dataset.permissions || '[]');

                document.getElementById('modalRoleName').textContent = name;
                document.getElementById('modalRoleCreated').textContent = created;

                const container = document.getElementById('modalRolePermissions');
                container.innerHTML = ''; // clear previous

                if (permissions.length > 0) {
                    permissions.forEach(p => {
                        const div = document.createElement('div');
                        div.classList.add('flex', 'items-center', 'space-x-2');

                        const checkbox = document.createElement('input');
                        checkbox.type = 'checkbox';
                        checkbox.checked = true;
                        checkbox.disabled = true;
                        checkbox.classList.add('rounded', 'border-gray-300', 'text-indigo-600');

                        const label = document.createElement('label');
                        label.textContent = p;
                        label.classList.add('text-gray-700');

                        div.appendChild(checkbox);
                        div.appendChild(label);

                        container.appendChild(div);
                    });
                } else {
                    container.textContent = 'No permissions assigned';
                }

                openRoleModal();
            });
        });

        // Open modal (keep your existing animation function)
        function openRoleModal() {
            const modal    = document.getElementById('roleModal');
            const backdrop = document.getElementById('roleModalBackdrop');
            const panel    = document.getElementById('roleModalPanel');

            modal.classList.remove('hidden');
            modal.offsetHeight;
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');
            panel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
            panel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
        }

        // Close modal (keep your existing function)
        function closeRoleModal() {
            const modal    = document.getElementById('roleModal');
            const backdrop = document.getElementById('roleModalBackdrop');
            const panel    = document.getElementById('roleModalPanel');

            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');

            panel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
            panel.classList.add('opacity-0', 'translate-y-4', 'sm:scale-95');

            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        // Close on backdrop click
        document.getElementById('roleModalBackdrop').addEventListener('click', closeRoleModal);

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !document.getElementById('roleModal').classList.contains('hidden')) {
                closeRoleModal();
            }
        });
    
</script>
@endsection