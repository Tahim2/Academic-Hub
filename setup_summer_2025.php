<?php

try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=student_hub', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Setting up Summer 2025 Semester ===\n\n";
    
    // Check if Summer 2025 already exists
    $stmt = $pdo->prepare('SELECT * FROM semesters WHERE name = ? AND code = ?');
    $stmt->execute(['Summer 2025', 'SUM2025']);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$existing) {
        // Insert Summer 2025 semester
        $stmt = $pdo->prepare('INSERT INTO semesters (name, code, start_date, end_date, is_current, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([
            'Summer 2025',
            'SUM2025', 
            '2025-06-01',
            '2025-08-31',
            1, // is_current
            1  // is_active
        ]);
        echo "✓ Summer 2025 semester created successfully\n";
    } else {
        echo "✓ Summer 2025 semester already exists\n";
        
        // Update to make it current
        $stmt = $pdo->prepare('UPDATE semesters SET is_current = 0');
        $stmt->execute();
        
        $stmt = $pdo->prepare('UPDATE semesters SET is_current = 1 WHERE id = ?');
        $stmt->execute([$existing['id']]);
        echo "✓ Summer 2025 set as current semester\n";
    }
    
    // Get the semester ID
    $stmt = $pdo->prepare('SELECT id FROM semesters WHERE name = ? AND code = ?');
    $stmt->execute(['Summer 2025', 'SUM2025']);
    $semester = $stmt->fetch(PDO::FETCH_ASSOC);
    $semesterId = $semester['id'];
    
    echo "\n=== Updating Faculty Course Assignments for Summer 2025 ===\n";
    
    // Update existing assignments to Summer 2025
    $stmt = $pdo->prepare('UPDATE faculty_course_assignments SET semester = ?, semester_type = ?, academic_year = ? WHERE semester != ?');
    $stmt->execute(['Summer 2025', 'Summer', 2025, 'Summer 2025']);
    
    echo "✓ Updated faculty course assignments to Summer 2025\n";
    
    echo "\n=== Creating Student Course Enrollments for Summer 2025 ===\n";
    
    // Get all students
    $stmt = $pdo->prepare('SELECT id FROM users WHERE role = ?');
    $stmt->execute(['student']);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get some courses for current semester (level 1 and 2 courses)
    $stmt = $pdo->prepare('SELECT id FROM courses WHERE level IN (1, 2) AND is_active = 1 LIMIT 10');
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($students as $student) {
        // Enroll each student in 3-4 random courses for Summer 2025
        $studentCourses = array_slice($courses, 0, rand(3, 4));
        
        foreach ($studentCourses as $course) {
            // Check if already enrolled
            $stmt = $pdo->prepare('SELECT id FROM student_courses WHERE user_id = ? AND course_id = ? AND semester_taken = ? AND year_taken = ?');
            $stmt->execute([$student['id'], $course['id'], 3, 2025]); // Summer is typically semester 3
            
            if (!$stmt->fetch()) {
                // Insert enrollment
                $stmt = $pdo->prepare('INSERT INTO student_courses (user_id, course_id, status, semester_taken, year_taken, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())');
                $stmt->execute([$student['id'], $course['id'], 'enrolled', 3, 2025]);
            }
        }
    }
    
    echo "✓ Created student enrollments for Summer 2025\n";
    
    echo "\n=== Summary ===\n";
    
    // Show current semester
    $stmt = $pdo->prepare('SELECT * FROM semesters WHERE is_current = 1');
    $stmt->execute();
    $currentSemester = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Current Semester: {$currentSemester['name']} ({$currentSemester['code']})\n";
    
    // Show faculty assignments
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM faculty_course_assignments WHERE semester = ?');
    $stmt->execute(['Summer 2025']);
    $assignmentCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Faculty Assignments for Summer 2025: {$assignmentCount['count']}\n";
    
    // Show student enrollments for Summer 2025
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM student_courses WHERE semester_taken = 3 AND year_taken = 2025');
    $stmt->execute();
    $enrollmentCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Student Enrollments for Summer 2025: {$enrollmentCount['count']}\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
