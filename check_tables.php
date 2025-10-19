<?php

try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=student_hub', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Database Table Structures ===\n\n";
    
    // Check courses table structure
    echo "Courses table structure:\n";
    $stmt = $pdo->query('DESCRIBE courses');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- {$row['Field']} ({$row['Type']})\n";
    }
    
    echo "\nSample courses data:\n";
    $stmt = $pdo->query('SELECT * FROM courses LIMIT 5');
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($courses as $course) {
        echo "- ID: {$course['id']}, Code: {$course['course_code']}, Name: {$course['course_name']}\n";
    }
    
    echo "\n\nfaculty_course_assignments table structure:\n";
    $stmt = $pdo->query('DESCRIBE faculty_course_assignments');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- {$row['Field']} ({$row['Type']})\n";
    }
    
    echo "\nSample faculty_course_assignments data:\n";
    $stmt = $pdo->query('SELECT * FROM faculty_course_assignments LIMIT 5');
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($assignments) > 0) {
        foreach ($assignments as $assignment) {
            echo "- Faculty ID: {$assignment['faculty_id']}, Course ID: {$assignment['course_id']}\n";
        }
    } else {
        echo "No assignments found.\n";
    }
    
    echo "\n\nstudent_courses table structure:\n";
    $stmt = $pdo->query('DESCRIBE student_courses');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- {$row['Field']} ({$row['Type']})\n";
    }
    
    echo "\nSample student_courses data:\n";
    $stmt = $pdo->query('SELECT * FROM student_courses LIMIT 5');
    $studentCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($studentCourses) > 0) {
        foreach ($studentCourses as $sc) {
            echo "- Student ID: {$sc['student_id']}, Course ID: {$sc['course_id']}\n";
        }
    } else {
        echo "No student courses found.\n";
    }
    
    // Check if semester table exists
    echo "\n\nSemesters table structure:\n";
    try {
        $stmt = $pdo->query('DESCRIBE semesters');
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "- {$row['Field']} ({$row['Type']})\n";
        }
        
        echo "\nSample semesters data:\n";
        $stmt = $pdo->query('SELECT * FROM semesters LIMIT 5');
        $semesters = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($semesters as $semester) {
            echo "- ID: {$semester['id']}, Name: {$semester['name']}\n";
        }
    } catch (Exception $e) {
        echo "Semesters table doesn't exist or error: " . $e->getMessage() . "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
