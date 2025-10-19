<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        $faculties = User::where('role', 'faculty')->with('department')->get();
        
        return view('admin.faculty.index', compact('departments', 'faculties'));
    }
}
