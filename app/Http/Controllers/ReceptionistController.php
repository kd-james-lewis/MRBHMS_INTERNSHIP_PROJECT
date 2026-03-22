<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;

class ReceptionistController extends Controller
{


    // Patient management
    public function getPatients()
    {
        $patients = User::where('role', 'patient')->get();
        return view('Admin.patients', compact('patients'));
    }




    // Update patient
    public function updatePatient(Request $request, $id)
    {
        $patient = User::findOrFail($id);
        if ($patient->role === 'patient') {
            $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email',
                'phone_number' => 'nullable|string|max:20',
                'date_of_birth' => 'nullable|date',
                'gender' => 'nullable|in:male,female,other',
            ]);
            $patient->first_name = $request->first_name;
            $patient->last_name = $request->last_name;
            $patient->email = $request->email;
            $patient->phone_number = $request->phone_number;
            $patient->date_of_birth = $request->date_of_birth;
            $patient->gender = $request->gender;
            $patient->save();
            return redirect()->back()->with('success', 'Patient updated successfully.');
        }
        return redirect()->back()->with('error', 'Only patients can be updated here.');
    }




    // Delete patient
    public function deletePatient($id)
    {
        $patient = User::findOrFail($id);
        if ($patient->role === 'patient') {
            $patient->delete();
            return redirect()->back()->with('success', 'Patient deleted successfully.');
        }
        return redirect()->back()->with('error', 'Only patients can be deleted.');
    }



    // creating patient by receptionist 
    public function createPatient(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'phone_number' => 'nullable|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:patient',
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
}
