<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));

    }
    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $inputs = $request->validate([
            'name' => ['required'],
            'company' => ['required'],
            'address' => ['required'],
            'aadhaar' => ['required', 'file', 'mimes:jpeg,png,jpg', 'max:2048'],
            'aadhaar_back' => ['required', 'file', 'mimes:jpeg,png,jpg', 'max:2048'],

        ]);
        if ($request->hasFile('aadhaar')) {
            $file = $request->file('aadhaar');
            $aadharFront = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('employee/aadhar/'), $aadharFront);
        } else {
            $aadharFront = "";
        }
        if ($request->hasFile('aadhaar_back')) {
            $fileBack = $request->file('aadhaar_back');
            $aadharBack = time() . '_' . $fileBack->getClientOriginalName();
            $fileBack->move(public_path('employee/aadhar/'), $aadharBack);
        } else {
            $aadharBack = "";
        }

        $employee = Employee::create([
            'name' => $request->input('name'),
            'company' => $request->input('company'),
            'address' => $request->input('address'),
            'aadhaar' => 'employee/aadhar/' . $aadharFront,
            'aadhaar_back' => 'employee/aadhar/' . $aadharBack,


        ]);

        return redirect()->route('employees.create')->with('success', 'Employee submitted successfully');
    }
}
