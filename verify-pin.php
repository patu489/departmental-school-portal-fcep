<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pin_code = $_POST['pin_code'];

    $stmt = $pdo->prepare("SELECT * FROM pins WHERE pin_code = ? AND student_id = ? AND is_used = FALSE");
    $stmt->execute([$pin_code, $student_id]);

    if ($stmt->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE pins SET is_used = TRUE WHERE pin_code = ?");
        $update->execute([$pin_code]);
        $message = "PIN verified successfully!";
    } else {
        $message = "Invalid or already used PIN.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify PIN</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>PIN Verification</h2>
    <form method="POST">
        <input type="text" name="pin_code" placeholder="Enter your PIN" required>
        <button type="submit">Verify</button>
        <?php if ($message) echo "<p class='success'>$message</p>"; ?>
    </form>
</div>
</body>
</html>