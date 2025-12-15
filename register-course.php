<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$success = "";

// Check PIN
$pin_check = $pdo->prepare("SELECT * FROM pins WHERE student_id = ? AND is_used = FALSE");
$pin_check->execute([$student_id]);
if ($pin_check->rowCount() === 0) {
    echo "<p class='error'>You must verify your PIN before registering courses.</p>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'];
    $check = $pdo->prepare("SELECT * FROM registrations WHERE student_id = ? AND course_id = ?");
    $check->execute([$student_id, $course_id]);

    if ($check->rowCount() > 0) {
        $success = "You have already registered for this course.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO registrations (student_id, course_id) VALUES (?, ?)");
        $stmt->execute([$student_id, $course_id]);
        $success = "Course registered successfully!";
    }
}

$courses = $pdo->query("SELECT * FROM courses WHERE level = '400'")->fetchAll(); // Adjust level as needed
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Register Courses</h2>
    <form method="POST">
        <select name="course_id" required>
            <option value="">Select a course</option>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['course_id'] ?>">
                    <?= $course['course_code'] ?> - <?= $course['course_title'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Register</button>
        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    </form>
</div>
</body>
</html>