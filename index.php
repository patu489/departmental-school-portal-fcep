<?php require 'includes/auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Course Registration Portal</h2>
    <form method="POST">
        <input type="text" name="matric_no" placeholder="Matric Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
        <p><a href="reset-password.php">Forgot password?</a></p>
    </form>
</div>
</body>
</html>