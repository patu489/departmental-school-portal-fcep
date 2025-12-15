<?php
require 'includes/db.php';

// Simple reset page to set a new password for a student by matric number.
// WARNING: This page displays the new password and should be restricted in production.

$error = '';
$success = '';
$new_password_shown = '';

function generate_password($len = 10) {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $max = strlen($chars) - 1;
    $pw = '';
    for ($i = 0; $i < $len; $i++) {
        $pw .= $chars[random_int(0, $max)];
    }
    return $pw;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_no = trim($_POST['matric_no'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');

    if ($matric_no === '') {
        $error = 'Please provide the student matric number or email.';
    } else {
        if ($new_password === '') {
            $new_password = generate_password(10);
        }

        // Try to locate the student using a few tolerant strategies
        try {
            // 1) exact match by matric_no or email
            $sel = $pdo->prepare('SELECT * FROM students WHERE matric_no = ? OR email = ?');
            $sel->execute([$matric_no, $matric_no]);
            $student = $sel->fetch(PDO::FETCH_ASSOC);

            // 2) case-insensitive match
            if (!$student) {
                $sel = $pdo->prepare('SELECT * FROM students WHERE UPPER(matric_no) = UPPER(?)');
                $sel->execute([$matric_no]);
                $student = $sel->fetch(PDO::FETCH_ASSOC);
            }

            // 3) normalized match (strip non-alphanumeric characters)
            if (!$student) {
                $normalized = preg_replace('/[^A-Za-z0-9]/', '', strtoupper($matric_no));
                $sel = $pdo->prepare("SELECT * FROM students WHERE REPLACE(REPLACE(REPLACE(UPPER(matric_no), '/', ''), '-', ''), ' ', '') = ?");
                $sel->execute([$normalized]);
                $student = $sel->fetch(PDO::FETCH_ASSOC);
            }

            // 4) partial LIKE match (show possible matches)
            $used_lookup = '';
            if ($student) {
                $used_lookup = $student['matric_no'];
                $hash = password_hash($new_password, PASSWORD_DEFAULT);
                $upd = $pdo->prepare('UPDATE students SET password = ? WHERE student_id = ?');
                $upd->execute([$hash, $student['student_id']]);
                if ($upd->rowCount() > 0) {
                    $success = 'Password reset successfully.';
                    $new_password_shown = $new_password;
                    $info = 'Matched student matric_no: ' . $used_lookup;
                } else {
                    $error = 'Failed to update password for the matched student.';
                }
            } else {
                // try LIKE search to offer suggestions
                $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $matric_no) . '%';
                $sel = $pdo->prepare('SELECT matric_no, full_name, email FROM students WHERE matric_no LIKE ? OR email LIKE ? LIMIT 10');
                $sel->execute([$like, $like]);
                $matches = $sel->fetchAll(PDO::FETCH_ASSOC);
                if ($matches) {
                    $error = 'No exact match. Possible students found:';
                } else {
                    $error = 'No student found with that matric number or email.';
                }
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Student Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Reset Student Password</h2>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if (!empty($info)): ?>
        <p class="info"><?php echo htmlspecialchars($info); ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <p><strong>Matric No:</strong> <?php echo htmlspecialchars($matric_no); ?></p>
        <p><strong>New Password:</strong> <?php echo htmlspecialchars($new_password_shown); ?></p>
    <?php endif; ?>

    <?php if (!empty($matches) && is_array($matches)): ?>
        <div class="matches">
            <p>Possible matches (click to copy matric_no):</p>
            <ul>
            <?php foreach ($matches as $m): ?>
                <li><?php echo htmlspecialchars($m['matric_no'] . ' — ' . ($m['full_name'] ?? '') . ' (' . ($m['email'] ?? '') . ')'); ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <label>Matric Number</label><br>
        <input type="text" name="matric_no" placeholder="e.g. UJ/2020/CSC/001" required value="<?php echo isset($matric_no) ? htmlspecialchars($matric_no) : ''; ?>"><br><br>

        <label>New Password (leave blank to auto-generate)</label><br>
        <input type="text" name="new_password" placeholder="Optional" value="<?php echo isset($_POST['new_password']) ? htmlspecialchars($_POST['new_password']) : ''; ?>"><br><br>

        <button type="submit">Reset Password</button>
    </form>
</div>
</body>
</html>
