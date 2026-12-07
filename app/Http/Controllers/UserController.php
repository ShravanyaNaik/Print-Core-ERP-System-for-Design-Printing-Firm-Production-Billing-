<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function create()
{
    return view('admin.UserCreate');
}

public function store(Request $request)
{
    User::create([
    'name' => $request->name,
    'email' => $request->email,
'password' => Hash::make($request->password), 
    'role' => $request->role
]);

    return redirect('/admin/users')->with('success', 'User Added');
}

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    public function update(Request $request, $id)
{
    User::where('id', $id)->update([
        'name' => $request->name,
        'email' => $request->email,
        'role' => strtolower($request->role) 
    ]);

    return redirect('/admin/users');
}


    public function delete($id)
    {
        User::where('id', $id)->delete();
        return redirect('/admin/users');
    }
}
