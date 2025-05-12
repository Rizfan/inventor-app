<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoleController extends Controller
{
    use AuthorizesRequests;
    //
    public function index()
    {
        $this->authorize('Manage Roles');
        $roles = Role::all();
        return view('pages.roles.index', compact('roles'));
    }

    public function create()
    {

        $this->authorize('Manage Roles');
        return view('pages.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $this->authorize('Manage Roles');
        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        Alert::success('Success', 'Role Created Successfully');
        return redirect()->route('roles.index');
    }

    public function edit(Role $role)
    {
        $this->authorize('Manage Roles');
        $permissions = [];
        $roles = Permission::where('name', 'like', '%Role%')->get();
        $users = Permission::where('name', 'like', '%User%')->get();
        $categories = Permission::where('name', 'like', '%Categor%')->get();
        $items = Permission::where('name', 'like', '%Item%')->get();

        //append badge, role, and user permission to permissions array
        $permissions = array_merge([['Roles', $roles], ['Users', $users], ['Categories', $categories], ['Items', $items]]);

        $rolePermissions = $role->permissions->pluck('id')->toArray();

        // dd($permissions);
        return view('pages.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $this->authorize('Manage Roles');

        if ($request->name == 'Administrator') {
            $role->syncPermissions($request->permissions, 'Manage Roles');
        } else {
            $role->syncPermissions($request->permissions);
        }

        $role->update(['name' => $request->name]);
        Alert::success('Success', 'Role Updated Successfully');
        return redirect()->route('roles.index');
    }
}
