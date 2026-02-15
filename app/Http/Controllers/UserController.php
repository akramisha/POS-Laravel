<?php

namespace App\Http\Controllers;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // register function
    public function showRegisterForm(){
        return view('register');
    }

    // register save
    public function register(Request $request){
        // validate
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:registers,email',
            'password' => 'required|min:8|max:20',
            'role' => 'required|in:admin,cashier,staff'
        ]);

        // save to database
        Register::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
             'role' => $request->role // store role
        ]);

        return redirect('/helo')->with('success', 'Registration successful. Please login.');
    }

    // show login
    public function showLoginForm(){
        return view('login');
    }

    // login user
    public function login(Request $request){
        // validate
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|max:20',
        ]);

        // check user
        $user = Register::where('email', $request->email)->first();
        if($user && Hash::check($request->password, $user->password)){
            // login success
            session(['user_id' => $user->id, 'user_name' => $user->name, 'user_role' => $user->role]);
            // Auth::login($user);
            if($user->role == 'admin'){
                return redirect('/')->with('success', 'Welcome Admin '.$user->name);
            } else {
                return redirect('/')->with('success', 'Welcome '.$user->name);
            }
        } else {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }
    }

    // logout
    public function logout(Request $request){
        // Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully.');
    }

    
}
