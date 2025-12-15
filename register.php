<?php
require 'includes/db.php';
$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_no = $_POST['matric_no'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = $_POST['level'];
    $department = $_POST['department'];

    $check = $pdo->prepare("SELECT * FROM students WHERE matric_no = ? OR email = ?");
    $check->execute([$matric_no, $email]);

    if ($check->rowCount() > 0) {
        $error = "Matric number or email already exists.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO students (matric_no, full_name, email, password, level, department) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$matric_no, $full_name, $email, $password, $level, $department]);
        $success = "Registration successful! You can now log in.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Student Registration</h2>
    <form method="POST">
        <input type="text" name="matric_no" placeholder="Matric Number" required>
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="level" required>
            <option value="">Select Level</option>
            <option value="100">100</option>
            <option value="200">200</option>
            <option value="300">300</option>
            <option value="400">400</option>
        </select>
        <select name="department" required>
            <option value="">Select Department</option>
            <option value="Computer Science">Computer Science</option>
        </select>
        <button type="submit">Register</button>
        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    </form>
</div>
</body>
</html>
