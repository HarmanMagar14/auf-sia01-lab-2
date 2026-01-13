<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

$input = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($input === '' || $password === '') {
    header('Location: login-form.php?error=' . urlencode('Invalid username or password'));
    exit;
}

// Try primary table `users` then fallback to `userdata` if prepare fails
$tablesToTry = ['users', 'userdata'];
$found = false;
$user = null;

foreach ($tablesToTry as $table) {
    if ($table === 'users') {
        $sql = "SELECT id, username, email, password, fullname FROM {$table} WHERE username = ? LIMIT 1";
    } else {
        $sql = "SELECT id, username, email, password FROM {$table} WHERE username = ? LIMIT 1";
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) continue;

    $stmt->bind_param('s', $input);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        if ($table === 'users') {
            $stmt->bind_result($id, $uname, $email, $hash, $fullname);
            $stmt->fetch();
            $user = ['id' => $id, 'username' => $uname, 'email' => $email, 'hash' => $hash, 'fullname' => $fullname];
        } else {
            $stmt->bind_result($id, $uname, $email, $hash);
            $stmt->fetch();
            $user = ['id' => $id, 'username' => $uname, 'email' => $email, 'hash' => $hash, 'fullname' => ''];
        }
        $found = true;
        $stmt->close();
        break;
    }
    $stmt->close();
}

if (!$found || !$user || !isset($user['hash'])) {
    error_log("LOGIN_FAILED: username={" . $input . "} reason=NOT_FOUND ip={" . $_SERVER['REMOTE_ADDR'] . "}");
    $conn->close();
    header('Location: login-form.php?error=' . urlencode('Invalid username or password'));
    exit;
}

if (password_verify($password, $user['hash'])) {
    // successful login
    $_SESSION['is_logged_in'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'] ?? '';
    $_SESSION['fullname'] = $user['fullname'] ?? '';
    $_SESSION['login_time'] = time();
    error_log("LOGIN_SUCCESS: user_id={" . $user['id'] . "} username={" . $user['username'] . "} ip={" . $_SERVER['REMOTE_ADDR'] . "}");
    $conn->close();
    header('Location: welcome.php');
    exit;
} else {
    error_log("LOGIN_FAILED: username={" . $input . "} reason=INVALID_PASSWORD ip={" . $_SERVER['REMOTE_ADDR'] . "}");
    $conn->close();
    header('Location: login-form.php?error=' . urlencode('Invalid username or password'));
    exit;
}

?>
