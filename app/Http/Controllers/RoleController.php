<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
class RoleController extends Controller
{ 
    public function index()
    {
        $roles =$this->getRole();
        $header_title = 'Role List';
        return view('auth.roles.index', compact('roles','header_title'));
    }

    public function create()
    {   
        $header_title = 'Create Role';
        return view('auth.roles.create', compact('header_title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
            'is_deleted' => 0,
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    // public function show($id)
    // {
    //     $role = Role::where('is_deleted', 0)->findOrFail($id);
    //     return view('auth.roles.show', compact('role'));
    // }
    public function show($id)
    {
        $role = Role::where('is_deleted', 0)->findOrFail($id);

        return response()->json([
            'id' => $role->id,
            'name' => $role->name,
            'created_at' => $role->created_at->format('M d, Y'),
        ]);
    }

    // =============================
    // EDIT
    // =============================
    public function edit($id)
    {
        $role = Role::where('is_deleted', 0)->findOrFail($id);
        $header_title = 'Edit Role';
        return view('auth.roles.edit', compact('role', 'header_title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
        ]);

        $role = Role::where('is_deleted', 0)->findOrFail($id);
        $role->update([
            'name' => $request->name,
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy($id)
    {
        $role = Role::where('is_deleted', 0)->findOrFail($id);

        $role->update([
            'is_deleted' => 1
        ]);

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }


    // == get role
    public function getRole()
    {
        return Role::where('is_deleted', 0)->paginate(10);
    }


    //== Add Permission to role
    public function addPermissionToRole($roleId)
    {
        $role = Role::where('is_deleted', 0)->findOrFail($roleId);

        $permissions = Permission::all();

        // ✅ Get only permission IDs
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('auth.roles.give-permissions', compact(
            'role',
            'permissions',
            'rolePermissions'
        ));
    }


// ===============================
// Update Permissions
// ===============================
    public function givePermissionToRole(Request $request, $roleId)
    {
        $role = Role::where('is_deleted', 0)->findOrFail($roleId);

        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // ✅ Convert IDs to Permission models
        $permissions = Permission::whereIn('id', $request->permissions ?? [])->get();

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Permissions updated successfully.');
    }
}
