# Fix for "Undefined variable $allSemesters" Error

## Problem
The CGPA tracker was showing an "Internal Server Error" with the message:
```
ErrorException: Undefined variable $allSemesters
```

This occurred at line 581 in `resources/views/grades/index.blade.php` where the view was trying to use `$allSemesters` in a foreach loop for the grade input form's semester selection dropdown.

## Root Cause
When we simplified the GradeController to fix the CGPA calculation, we removed the `$allSemesters` variable generation logic, but the view was still expecting this variable to populate the semester dropdown in the grade input form.

## Solution Implemented

### 1. Added $allSemesters Generation Logic
Added back the semester generation logic in `GradeController.php` after the CGPA calculation:

```php
// Generate allSemesters for grade input form
$allSemesters = [];
for ($level = 1; $level <= 4; $level++) {
    for ($term = 1; $term <= 3; $term++) {
        $semesterNames = [1 => 'Spring', 2 => 'Summer', 3 => 'Fall'];
        $semesterName = $semesterNames[$term] ?? "Term {$term}";
        $fullName = "Level {$level} - {$semesterName}";
        
        // Check if user has courses in this semester
        $hasGrades = $studentCourses->where('level', $level)->where('term', $term)->count() > 0;
        
        // Check if this semester is available for input (current or future semesters)
        $isAvailableForInput = ($level > $currentLevel) || 
                             ($level == $currentLevel && $term >= $currentTerm);
        
        $allSemesters[$fullName] = [
            'level' => $level,
            'term' => $term,
            'name' => $semesterName,
            'has_grades' => $hasGrades,
            'is_available_for_input' => $isAvailableForInput || !$hasGrades
        ];
    }
}
```

### 2. Added Variable to View Data
Updated the `compact()` statement in the controller's return statement to include `'allSemesters'`:

```php
return view('grades.index', compact(
    'semesterData',
    'semesterGPAs', 
    'cgpa',
    'totalCredits',
    'totalGradePoints',
    'currentLevel',
    'currentTerm', 
    'remainingSemesters',
    'remainingCredits',
    'user',
    'allSemesters'  // <- Added this line
));
```

## Result
- The "Undefined variable $allSemesters" error is now resolved
- The grades page loads successfully
- The semester selection dropdown in the grade input form is properly populated
- All 12 semester options (4 levels × 3 terms) are available for selection
- Maintains all the previous CGPA calculation fixes

## Verification
Test results show the controller now properly passes:
- ✅ `allSemesters`: array with 12 items
- ✅ `cgpa`: 3.55 (correctly calculated)
- ✅ `totalCredits`: 29.5 (correctly calculated)
- ✅ All other required variables

The CGPA tracker is now fully functional with proper data display and grade input capabilities.
