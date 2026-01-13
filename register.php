<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: registration-form.php');
	exit;
}


$email = trim($_POST['email'] );
$username = trim($_POST['username']);
$password = $_POST['password'];
$fullname = trim($_POST['fullname']);

$password_hashed = password_hash($password, PASSWORD_DEFAULT);
// basic validation
if (empty($username) || empty($email) || empty($password)) {
    header('Location: registration-form.php?error=' . urlencode('All fields are required'));
    exit;
}

// check username exists
$checkUser = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
if (!$checkUser) {
    header('Location: registration-form.php?error=' . urlencode('Database error'));
    exit;
}
$checkUser->bind_param("s", $username);
$checkUser->execute();
$checkUser->store_result();
if ($checkUser->num_rows > 0) {
    $checkUser->close();
    $conn->close();
    header('Location: registration-form.php?error=' . urlencode('Username already exists'));
    exit;
}
$checkUser->close();

// check email exists
$checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
if (!$checkEmail) {
    header('Location: registration-form.php?error=' . urlencode('Database error'));
    exit;
}
$checkEmail->bind_param("s", $email);
$checkEmail->execute();
$checkEmail->store_result();
if ($checkEmail->num_rows > 0) {
    $checkEmail->close();
    $conn->close();
    header('Location: registration-form.php?error=' . urlencode('Email already exists'));
    exit;
}
$checkEmail->close();

// insert user
$stmt = $conn->prepare("INSERT INTO users (username, email, password, fullname) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    header('Location: registration-form.php?error=' . urlencode('Database error: cannot prepare insert'));
    exit;
}
$stmt->bind_param("ssss", $username, $email, $password_hashed, $fullname);

if ($stmt->execute()) {
    error_log("REGISTRATION_SUCCESS: username={" . $username . "} email={" . $email . "} ip={" . $_SERVER['REMOTE_ADDR'] . "}");
    $stmt->close();
    $conn->close();
    header('Location: login-form.php?registered=1');
    exit;
} else {
    $error = 'Error: ' . $stmt->error;
    $stmt->close();
    $conn->close();
    header('Location: registration-form.php?error=' . urlencode($error));
    exit;
}

?>
