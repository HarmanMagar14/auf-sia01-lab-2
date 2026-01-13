<?php
session_start();
include 'db.php';

if (empty($_SESSION['is_logged_in'])) {
    header('Location: login-form.php');
    exit;
}

$username = $_SESSION['username'] ?? '';
$email = $_SESSION['email'] ?? '';
$fullname = $_SESSION['fullname'] ?? '';
$login_time = $_SESSION['login_time'] ?? time();

// Fetch all registered users from `users` and `userdata` tables
$allUsers = [];

$res = $conn->query("SELECT username, email, fullname, created_at FROM users ORDER BY id ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $allUsers[] = $row;
    }
    $res->free();
}

$res2 = $conn->query("SELECT username, email, '' AS fullname, created_at FROM users ORDER BY id ASC");
if ($res2) {
    while ($row = $res2->fetch_assoc()) {
        $allUsers[] = $row;
    }
    $res2->free();
}

$conn->close();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;padding:20px}
        .info{background:#e9f7ef;padding:12px;border-radius:6px;margin-bottom:16px}
        table{border-collapse:collapse;width:100%;margin-top:12px}
        th,td{border:1px solid #ddd;padding:8px;text-align:left}
        th{background:#f4f4f4}
    </style>
</head>
<body>
    <h2>Login successful</h2>

    <div class="info">
        <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Full name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
        <p><strong>Login time:</strong> <?php echo date('Y-m-d H:i:s', $login_time); ?></p>
        <form action="logout.php" method="post" style="margin-top:8px">
            <button type="submit" style="padding:8px 12px">Logout</button>
        </form>
    </div>

    <h3>Registered users</h3>
    <table>
        <thead>
            <tr><th>Username</th><th>Email</th><th>Full name</th><th>Registered</th></tr>
        </thead>
        <tbody>
        <?php if (empty($allUsers)): ?>
            <tr><td colspan="4">No users found.</td></tr>
        <?php else: ?>
            <?php foreach ($allUsers as $u): ?>
                <tr>
                    <td><?php echo htmlspecialchars($u['username']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($u['created_at'] ?? ''); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
