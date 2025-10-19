<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('admin.students.index', compact('departments'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'student_id' => 'required|string'
        ]);

        $student = User::where('role', 'student')
            ->where('department_id', $request->department_id)
            ->where(function($query) use ($request) {
                $query->where('id', $request->student_id)
                      ->orWhere('email', 'like', '%' . $request->student_id . '%')
                      ->orWhere('name', 'like', '%' . $request->student_id . '%');
            })
            ->with('department')
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found in the selected department.'
            ]);
        }

        // Calculate current semester (you may need to adjust this logic based on your system)
        $currentSemester = $this->calculateCurrentSemester($student);
        
        // Calculate CGPA (you may need to adjust this based on your grading system)
        $cgpa = $this->calculateCGPA($student);

        return response()->json([
            'success' => true,
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'department' => $student->department->name ?? 'N/A',
                'current_semester' => $currentSemester,
                'cgpa' => $cgpa
            ]
        ]);
    }

    private function calculateCurrentSemester($student)
    {
        // Get the current semester number from the User model's method
        $semesterNumber = $student->getCurrentSemesterNumber();
        
        // Convert number to ordinal format (1st, 2nd, 3rd, etc.)
        $suffix = match ($semesterNumber % 10) {
            1 => $semesterNumber % 100 === 11 ? 'th' : 'st',
            2 => $semesterNumber % 100 === 12 ? 'th' : 'nd',
            3 => $semesterNumber % 100 === 13 ? 'th' : 'rd',
            default => 'th'
        };
        
        return $semesterNumber . $suffix . ' Semester';
    }

    private function calculateCGPA($student)
    {
        // Get student's completed courses with grades
        $studentCourses = \App\Models\StudentCourse::where('user_id', $student->id)
            ->with('course')
            ->where('status', 'completed')
            ->get();
        
        if ($studentCourses->isEmpty()) {
            return 0.00;
        }
        
        // Calculate overall CGPA from all completed courses
        $totalCredits = 0;
        $totalGradePoints = 0;
        
        foreach ($studentCourses as $course) {
            $credits = $course->course->credits ?? 3;
            $totalCredits += $credits;
            $totalGradePoints += $credits * $course->grade_point;
        }
        
        return $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0.00;
    }
}
