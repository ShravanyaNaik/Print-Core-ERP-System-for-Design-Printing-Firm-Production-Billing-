<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if(!$user){
            return back()->with('error','Email not found');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')->with('success','Password reset successful');
    }
}

