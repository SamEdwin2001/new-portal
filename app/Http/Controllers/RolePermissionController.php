<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function create()
    {
        $permissions = Permission::all();
    
        $grouped = [];
    
        foreach ($permissions as $permission) {
            $parts = explode(' ', $permission->name);
    
            // Ensure there are at least 2 parts to avoid error
            if (count($parts) < 2) continue;
    
            $action = $parts[0]; // e.g., "Manage"
            $module = implode(' ', array_slice($parts, 1)); // e.g., "Client"
    
            $grouped[$module][$action] = $permission->name;
        }
    
        return view('admin.roles.create', compact('grouped'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
        ]);
    
        // $role = Role::create(['name' => $request->name]);
        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'employee', // specify correct guard
        ]);

        if ($request->permissions) {
            $role->givePermissionTo($request->permissions);
        }
    
        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }


    /*public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }*/
    
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray();
    
        $grouped = [];
    
        foreach ($permissions as $permission) {
            $parts = explode(' ', $permission->name);
    
            if (count($parts) < 2) continue;
    
            $action = $parts[0];
            $module = implode(' ', array_slice($parts, 1));
    
            $grouped[$module][$action] = $permission->name;
        }
    
        return view('admin.roles.edit', compact('role', 'grouped', 'rolePermissions'));
    }
    
    /*
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->syncPermissions($request->permissions ?? []);
        
        // dd($role);
        return redirect()->route('admin.roles.index')->with('success', 'Permissions updated.');
    }
    */
    
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
    
        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $id,
            'permissions' => 'array',
        ]);
    
        $role->name = $request->name;
        $role->save(); // Save updated name
    
        $role->syncPermissions($request->permissions ?? []);
    
        return redirect()->route('admin.roles.index')->with('success', 'Permissions updated.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
    
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

}

?>