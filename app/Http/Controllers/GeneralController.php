<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;
use Illuminate\Http\Request;

class GeneralController extends Controller
{






    // display dashboard with stats and patient list
   public function showDashboard()
{
    // 1. Get the user from your custom session
    $user = session('user');

    // 2. Security Check: If the session expired or user isn't logged in
    if (!$user) {
        return redirect('/login')->with('error', 'Please login to access the dashboard.');
    }

    // 3. Data Fetching (Available to all 7 roles)
    $patients = User::whereIn('role', ['patient', 'Patient'])->orderBy('created_at', 'desc')->get();
    $staff = User::whereNotIn('role', ['patient', 'Patient'])->orderBy('created_at', 'desc')->get();
    $departments = \App\Models\Department::withCount(['doctors'])->get();
    $feedbacks = \App\Models\Feedback::with('patient', 'department')->orderBy('created_at', 'desc')->get();

    // Stats
    $totalUsers = User::count();
    $totalDoctors = User::whereIn('role', ['doctor', 'Doctor'])->count();
    $totalPatients = $patients->count();
    $totalNurses = User::whereIn('role', ['nurse', 'Nurse'])->count();

    // 4. Dynamic View Path
    // This converts "Receptionist" to "receptionist" to match your file names
    $rolePath = strtolower($user->role);
    $viewName = "Dashboard." . $rolePath;

    // 5. Final Return
    if (view()->exists($viewName)) {
        return view($viewName, compact(
            'patients', 
            'staff', 
            'departments', 
            'totalUsers', 
            'totalDoctors', 
            'totalPatients', 
            'totalNurses',
            'feedbacks'     ,
        ));
    }

    abort(404, "Dashboard view for {$rolePath} not found in resources/views/Dashboard/");
}








    // Update user profile
    public function updateProfile(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . session('user')->id,
            'phone_number' => 'nullable|string|max:20',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $user = session('user');

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        $user->department_id = $request->department_id;

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image && file_exists(storage_path('app/public/' . $user->profile_image))) {
                unlink(storage_path('app/public/' . $user->profile_image));
            }
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $path;
        }

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        // Reload user with department relationship
        $user = User::with('department')->find($user->id);
        session(['user' => $user]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }








// Patient dashboard
    public function showPatientDashboard()
    {
        $patient = session('user');
        $departments = \App\Models\Department::all();
        $feedbacks = \App\Models\Feedback::with('patient', 'department')->orderBy('created_at', 'desc')->get();
        return view('Dashboard.patient', [
            'patient' => $patient,
            'departments' => $departments,
            'feedbacks' => $feedbacks,
        ]);
    }


}
