<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
        'first_name' => 'required',
        'last_name' => 'required',
        'date_of_birth' => 'nullable|date',
        'gender' => 'nullable|in:male,female,other',
        'phone_number' => 'nullable|string|max:20',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:6',
        'role' => 'required|in:admin,doctor,nurse,receptionist,lab_technician,pharmacist,patient',
    ]);

    User::create([
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'date_of_birth' => $request->date_of_birth,
        'gender' => $request->gender,
        'phone_number' => $request->phone_number,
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
