<?php
// registration-form.php
// Simple registration form that posts to register.php
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <style>label{display:block;margin-top:8px;}input{width:30%;padding:8px;margin-top:4px}</style>
  </head>
<body>
  <h2>Create Your Account</h2>

  <?php if (!empty($_GET['error'])): ?>
    <div style="color:#a94442;background:#f2dede;padding:10px;border-radius:4px;margin-bottom:12px;">
      <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
  <?php endif; ?>

  <form action="register.php" method="post">
    <label for="fullname">Full Name</label>
    <input type="text" name="fullname" id="fullname" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>

    <label for="username">Username</label>
    <input type="text" name="username" id="username" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>
    <br>

    <button type="submit" style="margin-top:12px;padding:8px 16px;">Create Account</button>
  </form>

  <p style="margin-top:12px;">Already have an account? <a href="login-form.php">Login</a></p>
</body>
</html>