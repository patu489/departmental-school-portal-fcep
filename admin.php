<?php
require 'includes/db.php';
$registrations = $pdo->query("
    SELECT s.full_name, s.matric_no, c.course_code, c.course_title
    FROM registrations r
    JOIN students s ON r.student_id = s.student_id
    JOIN courses c ON r.course_id = c.course_id
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>All Course Registrations</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Student Name</th>
            <th>Matric No</th>
            <th>Course Code</th>
            <th>Course Title</th>
        </tr>
        <?php foreach ($registrations as $reg): ?>
        <tr>
            <td><?= $reg['full_name'] ?></td>
            <td><?= $reg['matric_no'] ?></td>
            <td><?= $reg['course_code'] ?></td>
            <td><?= $reg['course_title'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
<!-- </html> -->