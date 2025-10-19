<?php

try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=student_hub', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== COURSES ===\n";
    $stmt = $pdo->query('SELECT course_code, course_name FROM courses LIMIT 10');
    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $course) {
        echo "- {$course['course_code']}: {$course['course_name']}\n";
    }
    
    echo "\n=== STUDENT ENROLLMENTS ===\n";
    $stmt = $pdo->query('SELECT sc.*, u.name as student_name, c.course_code FROM student_courses sc JOIN users u ON sc.student_id = u.id JOIN courses c ON sc.course_id = c.id LIMIT 10');
    foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $enrollment) {
        echo "- {$enrollment['student_name']} enrolled in {$enrollment['course_code']}\n";
    }
    
    echo "\n=== FACULTY ASSIGNMENTS ===\n";
    $stmt = $pdo->query('SELECT fca.*, u.name as faculty_name, c.course_code FROM faculty_course_assignments fca JOIN users u ON fca.faculty_id = u.id JOIN courses c ON fca.course_id = c.id');
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($assignments) > 0) {
        foreach($assignments as $assignment) {
            echo "- {$assignment['faculty_name']} assigned to {$assignment['course_code']} (Semester: {$assignment['semester']})\n";
        }
    } else {
        echo "No faculty assignments found.\n";
    }
    
    echo "\n=== SEMESTERS ===\n";
    $stmt = $pdo->query('SELECT * FROM semesters ORDER BY start_date DESC');
    $semesters = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($semesters) > 0) {
        foreach($semesters as $semester) {
            echo "- {$semester['name']} ({$semester['start_date']} to {$semester['end_date']})\n";
        }
    } else {
        echo "No semesters found.\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
