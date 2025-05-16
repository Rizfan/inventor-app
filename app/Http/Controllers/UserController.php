<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Imports\UsersImport;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    use AuthorizesRequests;
    //
    public function index()
    {
        $this->authorize('Manage Users');
        $users = User::all();

        $title = 'Delete Data!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
        return view('pages.users.index', compact('users'));
    }
    public function create()
    {
        $this->authorize('Create User');
        $roles = Role::all();
        return view('pages.users.create', compact('roles'));
    }
    public function store(StoreUserRequest $request)
    {
        $this->authorize('Create User');
        $user = User::create($request->all());
        $user->assignRole($request->roles);

        Alert::success('Success', 'User created successfully');
        return redirect()->route('users.index');
    }

    public function show(User $user)
    {
        $this->authorize('Manage Users');
        $roles = Role::all();

        $audits = $user->audits()->get();
        return view('pages.users.detail', compact('user', 'roles', 'audits'));
    }

    public function edit(User $user)
    {
        $this->authorize('Edit User');
        $roles = Role::all();
        return view('pages.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('Edit User');
        $request->validated();
        $user->update(
            [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password ? $request->password : $user->password,
            ]
        );

        $user->syncRoles($request->roles);

        Alert::success('Success', 'User updated successfully');
        return redirect()->route('users.index');
    }

    public function destroy(User $user)
    {
        $this->authorize('Delete User');
        $user->delete();

        Alert::success('Success', 'User deleted successfully');
        return redirect()->route('users.index');
    }

    public function import(Request $request)
    {

        $this->authorize('Manage Users');
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:512',
        ]);
        try {
            $path = $request->file('file')->store('imports');
            Excel::queueImport(new UsersImport, $path, 'local');

            Alert::toast('Importing Users', 'info');
        } catch (\Exception $e) {
            Alert::error('Error', 'Failed to import users!');
        }
        return redirect()->route('users.index');
    }

    public function export()
    {
        $this->authorize('Manage Users');
        // dd("aaaaa");
        $users = Excel::download(new UsersExport, 'users.xlsx');
        return $users;
    }

    public function restore($id)
    {
        $this->authorize('Users Restore');
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        Alert::success('Success', 'User restored successfully');
        return redirect()->route('users.index');
    }
    public function recycle()
    {
        $this->authorize('Users Restore');
        $users = User::onlyTrashed()->get();
        return view('pages.users.recycle', compact('users'));
    }
}
