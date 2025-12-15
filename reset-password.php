<?php
require 'includes/db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE students SET password = ? WHERE email = ?");
        $update->execute([$new_password, $email]);
        $message = "Password reset successfully!";
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Reset Password</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="password" name="new_password" placeholder="New password" required>
        <button type="submit">Reset</button>
        <?php if ($message) echo "<p class='success'>$message</p>"; ?>
    </form>
</div>
</body>
</html>
