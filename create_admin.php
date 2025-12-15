<?php
// create_admin.php
// Usage (web):  http://localhost/course-registration-portal/create_admin.php?username=admin&password=AdminPass123
// Usage (cli):  php create_admin.php admin AdminPass123

require_once __DIR__ . '/includes/db.php';

function out($msg) {
    if (php_sapi_name() === 'cli') {
        echo $msg . PHP_EOL;
    } else {
        echo nl2br(htmlspecialchars($msg)) . "<br>\n";
    }
}

// Get username/password from CLI args or GET params
$username = null;
$password = null;

if (php_sapi_name() === 'cli') {
    global $argv;
    if (!empty($argv[1])) $username = $argv[1];
    if (!empty($argv[2])) $password = $argv[2];
} else {
    $username = $_GET['username'] ?? null;
    $password = $_GET['password'] ?? null;
}

if (empty($username) || empty($password)) {
    out('No username/password provided.');
    out('Provide via query params: ?username=admin&password=Secret');
    out('Or via CLI: php create_admin.php admin Secret');
    out('Aborting.');
    exit(1);
}

try {
    // Ensure admins table exists (setup.sql should have created it)
    // Check for any existing admin accounts
    $stmt = $pdo->query('SELECT COUNT(*) AS cnt FROM admins');
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $count = (int)($row['cnt'] ?? 0);

    if ($count > 0) {
        out("Admin table already contains $count account(s). No action taken.");
        out('If you want to add another admin, run this script with a different username.');
        exit(0);
    }

    // Check whether username already exists just in case
    $check = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
    $check->execute([$username]);
    if ($check->fetch()) {
        out('An admin with that username already exists. No action taken.');
        exit(0);
    }

    // Hash password and insert
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $ins = $pdo->prepare('INSERT INTO admins (username, password, role) VALUES (?, ?, ?)');
    $ins->execute([$username, $hash, 'admin']);

    out('Admin account created successfully.');
    out('Username: ' . $username);

    // Decide whether to delete this file after creation
    if (php_sapi_name() === 'cli') {
        global $argv;
        $doDelete = false;
        if (!empty($argv[3]) && in_array(strtolower($argv[3]), ['delete', '--delete', 'remove'])) {
            $doDelete = true;
        }
        if ($doDelete) {
            $path = realpath($argv[0]);
            if ($path && is_writable($path) && unlink($path)) {
                out('create_admin.php removed from filesystem (CLI request).');
            } else {
                out('Could not remove create_admin.php automatically. Please delete it manually.');
            }
        } else {
            out('create_admin.php remains in place. To remove it now run this script with third arg "delete".');
        }
    } else {
        // Web request: auto-delete unless keep=1 provided
        $keep = $_GET['keep'] ?? null;
        if ($keep !== '1') {
            $me = __FILE__;
            if (is_writable($me) && @unlink($me)) {
                out('create_admin.php removed from webroot for security.');
            } else {
                out('Could not remove create_admin.php automatically; please delete it manually.');
            }
        } else {
            out('create_admin.php left in place because you passed ?keep=1');
        }
    }
    exit(0);
} catch (PDOException $e) {
    out('Database error: ' . $e->getMessage());
    exit(1);
}
