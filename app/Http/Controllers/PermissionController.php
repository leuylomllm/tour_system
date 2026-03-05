<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::paginate(10);
        $header_title = 'Permissions List';
        return view('auth.permissions.index', compact('permissions', 'header_title'));
    }

    public function create()
    {
        $header_title = 'Create Permission';
        return view('auth.permissions.create', compact('header_title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
        ]);

        Permission::create(['name' => $request->name]);

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        $header_title = 'Edit Permission';
        return view('auth.permissions.edit', compact('permission', 'header_title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name,' . $id,
        ]);
        Permission::findOrFail($id)->update(['name'=> $request->name]);
        return redirect()->route('permissions.index')->with('success','Permission updated successfully');
    }

    public function destroy($id)
    {
        //
    }
}
