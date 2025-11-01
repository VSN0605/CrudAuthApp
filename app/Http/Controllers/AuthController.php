<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

// use App\Http\Controllers\Log;

class AuthController extends Controller
{
    public function showRegister() {

        if(Auth::check()){
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request) {


        $validatior = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
            'role' => 'required|in:Admin,User',
        ]);

        if($validatior->fails()) {
            return response()->json(['response' => 'error', 'errors' => $validatior->errors()], 422);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => strtolower($request->role),
            'password' => Hash::make($request->password),
        ]);

        // return redirect()->route('login');
        return response()->json(['response' => 'success', 'message' => 'User registered successfully']);
    }

    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)) {
            $user = Auth::user();

            if($user->role == 'admin'){
                // return redirect('/admin/dashboard');
                return redirect()->route('admin.dashboard');
            } else{
                // return redirect('/user/dashboard');
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors(['email'=>'Invalid email credential']);
    }

    public function showLogin() {
 
        if(Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.dashboard');
        }
        return view('auth.login');
    }

    public function logout() { 
        Auth::logout();
        session()->flush();
        return redirect('/login');
    }
}
