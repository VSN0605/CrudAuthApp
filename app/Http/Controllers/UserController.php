<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function userDashboard() {
        return view('user.dashboard');
    }
    
    public function index() {
        $users = User::all();
        return view('posts.users', compact('users'));
    }

    public function edit( User $user)
    {
       
        return view('posts.edituser', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'role' => 'required|string|in:admin,user',
        ]);

        $user->update($validated);
        return response()->json(['response' => 'success']);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['status' => 'success', 'message' => 'User deleted successfully']);
    }

}
