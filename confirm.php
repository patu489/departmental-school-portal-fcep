<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$registrations = $pdo->prepare("
    SELECT c.course_code, c.course_title
    FROM registrations r
    JOIN courses c ON r.course_id = c.course_id
    WHERE r.student_id = ?
");
$registrations->execute([$student_id]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirmation Slip</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Course Registration Confirmation</h2>
    <p>Student: <?= $_SESSION['full_name'] ?></p>
    <table border="1" cellpadding="10">
        <tr>
            <th>Course Code</th>
            <th>Course Title</th>
        </tr>
        <?php foreach ($registrations as $course): ?>
        <tr>
            <td><?= $course['course_code'] ?></td>
            <td><?= $course['course_title'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
<!-- </html> -->