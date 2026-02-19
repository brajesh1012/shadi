<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid Credentials');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
	
	public function profile()
	{
		return view('admin.profile');
	}
	public function updateProfile(Request $request)
	{
		$admin = auth()->guard('admin')->user();

		$request->validate([
			'name' => 'required|string|max:255',
			'email' => 'required|email|unique:admins,email,' . $admin->id,
			'password' => 'nullable|min:6|confirmed'
		]);

		$admin->name = $request->name;
		$admin->email = $request->email;

		if (!empty($request->password)) {
			$admin->password = Hash::make($request->password);
		}

		$admin->save();

		return back()->with('success', 'Profile updated successfully');
	}
}
