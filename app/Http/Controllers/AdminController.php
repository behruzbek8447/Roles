<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $teacherRole = Role::where('name', 'Teacher')->first();
        $teacherRoleId = $teacherRole->id;

        $teachers = User::whereHas('roles', function ($query) use ($teacherRoleId) {
            $query->where('role_id', $teacherRoleId);
        })->get();

        return view('admin.dashboard', compact('teachers'));
    }

    public function storeTeacher(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->save();

        $teacherRole = Role::where('name', 'Teacher')->first();
        $user->roles()->attach($teacherRole->id);

        return redirect('/admin/dashboard')->with('success', 'Teacher yaratildi.');
    }

    public function updateTeacher(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save();

        return redirect('/admin/dashboard')->with('success', 'Teacher tahrirlandi.');
    }
}