<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoleController extends Controller
{
    use AuthorizesRequests;
    //
    public function index()
    {
        $this->authorize('Manage Roles');
        $roles = Role::all();

        $title = 'Delete Data!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
        return view('pages.roles.index', compact('roles'));
    }

    public function create()
    {

        $this->authorize('Create Role');

        $permissions = [];
        $roles = Permission::where('name', 'like', '%Role%')->get();
        $users = Permission::where('name', 'like', '%User%')->get();
        $categories = Permission::where('name', 'like', '%Categor%')->get();
        $items = Permission::where('name', 'like', '%Item%')->get();
        $transactions = Permission::where('name', 'like', '%Transaction%')->get();
        $restore = Permission::where('name', 'like', '%Audit%')->get();

        //append badge, role, and user permission to permissions array
        $permissions = array_merge([['Roles', $roles], ['Restore', $restore], ['Users', $users], ['Categories', $categories], ['Items', $items], ['Transactions', $transactions]]);

        return view('pages.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $this->authorize('Create Role');
        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        $role->syncPermissions($request->permissions);

        Alert::success('Success', 'Role Created Successfully');
        return redirect()->route('roles.index');
    }

    public function show(Role $role)
    {
        $this->authorize('Manage Roles');
        $permissions = [];
        $roles = Permission::where('name', 'like', '%Role%')->get();
        $users = Permission::where('name', 'like', '%User%')->get();
        $categories = Permission::where('name', 'like', '%Categor%')->get();
        $items = Permission::where('name', 'like', '%Item%')->get();
        $transactions = Permission::where('name', 'like', '%Transaction%')->get();
        $restore = Permission::where('name', 'like', '%Audit%')->get();

        //append badge, role, and user permission to permissions array
        $permissions = array_merge([['Roles', $roles], ['Restore', $restore], ['Users', $users], ['Categories', $categories], ['Items', $items], ['Transactions', $transactions]]);

        $audits = $role->audits()->get();

        $rolePermissions = $role->permissions->pluck('uuid')->toArray();
        return view('pages.roles.detail', compact('role', 'permissions', 'rolePermissions', 'audits'));
    }

    public function edit(Role $role)
    {
        $this->authorize('Edit Role');
        $permissions = [];
        $roles = Permission::where('name', 'like', '%Role%')->get();
        $users = Permission::where('name', 'like', '%User%')->get();
        $categories = Permission::where('name', 'like', '%Categor%')->get();
        $items = Permission::where('name', 'like', '%Item%')->get();
        $transactions = Permission::where('name', 'like', '%Transaction%')->get();
        $restore = Permission::where('name', 'like', '%Audit%')->get();

        //append badge, role, and user permission to permissions array
        $permissions = array_merge([['Roles', $roles], ['Restore', $restore], ['Users', $users], ['Categories', $categories], ['Items', $items], ['Transactions', $transactions]]);

        $rolePermissions = $role->permissions->pluck('uuid')->toArray();

        // dd($permissions);
        return view('pages.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $this->authorize('Edit Role');

        if ($request->name == 'Administrator') {
            $role->syncPermissions($request->permissions, 'Manage Roles');
        } else {
            $role->syncPermissions($request->permissions);
        }

        $role->update(['name' => $request->name]);
        Alert::success('Success', 'Role Updated Successfully');
        return redirect()->route('roles.index');
    }

    public function destroy(Role $role)
    {
        $this->authorize('Delete Role');
        if ($role->name == 'Administrator') {
            Alert::error('Error', 'You cannot delete this role');
            return redirect()->route('roles.index');
        }
        $role->delete();
        Alert::success('Success', 'Role Deleted Successfully');
        return redirect()->route('roles.index');
    }

    public function restore($id)
    {
        $this->authorize('Roles Restore');
        $role = Role::onlyTrashed()->find($id);
        if ($role) {
            $role->restore();
            Alert::success('Success', 'Role Restored Successfully');
            return redirect()->route('roles.index');
        } else {
            Alert::error('Error', 'Role not found');
            return redirect()->route('roles.index');
        }
    }
    public function recycle()
    {
        $this->authorize('Roles Restore');
        $roles = Role::onlyTrashed()->get();
        return view('pages.roles.recycle', compact('roles'));
    }
}
