<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        $roles = Role::all();

        foreach ($users as $user) {
            $userRoles = $user->roles;
            $user->role_name = $userRoles->first()->name ?? 'No Role';
        }

        return view('super-admin.dashboard', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|exists:roles,id',
        ]);

        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');
        $roleId = $request->input('role');

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->save();

        $user->roles()->sync([$roleId]);

        return redirect('/super-admin/dashboard')->with('success', 'User yaratildi.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|exists:roles,id',
        ]);

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();

        $roleId = $request->input('role');
        $user->roles()->sync([$roleId]);

        return redirect('/super-admin/dashboard')->with('success', 'User tahrirlandi.');
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/super-admin/dashboard')->with('success', 'User ochirildi.');
    }
}