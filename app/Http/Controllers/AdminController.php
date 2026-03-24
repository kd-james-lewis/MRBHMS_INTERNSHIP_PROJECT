<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;

class AdminController extends Controller
{







    // Create new user (admin can create staff or patients)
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






    // Update staff member
    public function updateStaff(Request $request, $id)
    {
        $staff = User::findOrFail($id);
        if ($staff->role !== 'patient') {
            $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email',
                'phone_number' => 'nullable|string|max:20',
                // Add other fields as needed
            ]);
            $staff->first_name = $request->first_name;
            $staff->last_name = $request->last_name;
            $staff->email = $request->email;
            $staff->phone_number = $request->phone_number;
            $staff->save();
            return redirect()->back()->with('success', 'Staff updated successfully.');
        }
        return redirect()->back()->with('error', 'Only staff can be updated here.');
    }






    // Delete staff member
    public function deleteStaff($id)
    {
        $staff = User::findOrFail($id);
        if ($staff->role !== 'patient') {
            $staff->delete();
            return redirect()->back()->with('success', 'Staff deleted successfully.');
        }
        return redirect()->back()->with('error', 'Only staff can be deleted here.');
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






    // Department CRUD

    public function listDepartments()
    {
        $departments = Department::all();
        return view('Dashboard.admin', compact('departments'));
    }

    public function storeDepartment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        Department::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return redirect()->back()->with('success', 'Department added successfully.');
    }

    public function editDepartment($id)
    {
        $department = Department::findOrFail($id);
        $departments = Department::all();
        return view('Dashboard.admin', compact('departments', 'department'));
    }

    public function updateDepartment(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $department->name = $request->name;
        $department->description = $request->description;
        $department->save();
        return redirect()->back()->with('success', 'Department updated successfully.');
    }

    public function deleteDepartment($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();
        return redirect()->back()->with('success', 'Department deleted successfully.');
    }







    // Patient feedback
    public function storeFeedback(Request $request)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
            'department_id' => 'required|exists:departments,id',
        ]);

        $patient = session('user');
        if ($patient->role !== 'patient') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        \App\Models\Feedback::create([
            'patient_id' => $patient->id,
            'department_id' => $request->department_id,
            'comment' => $request->comment,
        ]);

        return response()->json(['success' => 'Feedback submitted successfully.']);
    }
}


