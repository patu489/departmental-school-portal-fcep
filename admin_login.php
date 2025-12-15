<?php
require 'includes/db.php';
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            // Redirect to admin area or requested page
            $redirect = '/course-registration-portal/reset_student_password.php';
            header("Location: $redirect");
            exit();
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
// Check if there are zero admins to surface the create-admin link
$adminCount = 0;
try {
    $row = $pdo->query('SELECT COUNT(*) AS cnt FROM admins')->fetch(PDO::FETCH_ASSOC);
    $adminCount = (int)($row['cnt'] ?? 0);
} catch (Exception $e) {
    // ignore — setup may be incomplete
}
if ($adminCount === 0) {
    echo '<a href="create_admin.php">Create Admin</a>';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Admin Login</h2>
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>