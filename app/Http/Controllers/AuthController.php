<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\user;

class AuthController extends Controller
{
    //show login page
    public function showLogin()
    {
         return view('Auth.Login');
    }



    // process login
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::with('department')->where('email', $request->email)->first();
    if ($user && Hash::check($request->password, $user->password)) {
        session(['user' => $user]);
        return redirect('/dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}



// redirect to dashboard
public function dashboard()
{
    $user = session('user');
    if (!$user) return redirect('/login');

    switch($user->role) {
        case 'admin':
            return redirect('/admin/dashboard');
        case 'doctor':
            return redirect('/doctor/dashboard');
        case 'nurse':
            return redirect('/nurse/dashboard');
        case 'receptionist':
            return redirect('/receptionist/dashboard');
        case 'patient':
            return redirect('/patient/dashboard');
        case 'lab_technician':
            return redirect('/lab_technician/dashboard');
        case 'pharmacist':
            return redirect('/pharmacy/dashboard');
    }
}



// process logout

public function logout()
{
    session()->forget('user');
    return redirect('/login');

}


}