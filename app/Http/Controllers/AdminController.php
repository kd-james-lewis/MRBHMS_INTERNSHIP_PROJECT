<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //


    public function showCreateUser()
    {
         return view('Auth.CreateUser');
    }


    public function createUser(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:6',
        'role' => 'required|in:admin,doctor,nurse,receptionist,lab_technician,pharmacist,patient',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect()->back()->with('success', 'User created successfully');
}







public function showDashboard()
{
    return view('dashboard.admin', [
        'totalUsers' => User::count(),
        'totalDoctors' => User::where('role', 'doctor')->count(),
        'totalPatients' => User::where('role', 'patient')->count(),
        'totalNurses' => User::where('role', 'nurse')->count(),
    ]);
}
}
