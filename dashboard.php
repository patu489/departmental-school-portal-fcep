<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <span>Welcome, <?php echo $_SESSION['full_name']; ?></span>
    <a href="verify-pin.php">Verify PIN</a>
    <a href="register-course.php">Register Courses</a>
    <a href="confirm.php">View Confirmation</a>
    <a href="logout.php">Logout</a>
</div>
<div class="container">
    <h2>Student Dashboard</h2>
    <p>Select an option from the menu above.</p>
</div>
</body>
</html>
