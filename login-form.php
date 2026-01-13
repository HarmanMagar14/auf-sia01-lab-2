<?php
// Minimal login form to receive redirected users after registration
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>Login</title>
	 <style>label{display:block;margin-top:8px;}input{width:30%;padding:8px;margin-top:4px}</style>
</head>
<body>
	<h2>Login</h2>

	<?php if (!empty($_GET['registered'])): ?>
		<div style="color:#155724;background:#d4edda;padding:10px;border-radius:4px;margin-bottom:12px;">
			Registration successful. Please log in.
		</div>
	<?php endif; ?>

	<?php if (!empty($_GET['error'])): ?>
		<div style="color:#a94442;background:#f2dede;padding:10px;border-radius:4px;margin-bottom:12px;">
			<?php echo htmlspecialchars($_GET['error']); ?>
		</div>
	<?php endif; ?>

	<form action="login.php" method="post">
		<label for="username">Username</label>
		<input type="text" name="username" id="username" required>

		<label for="password">Password</label>
		<input type="password" name="password" id="password" required>
        <br>

		<button type="submit" style="margin-top:12px;padding:8px 16px;">Login</button>
	</form>

	<p style="margin-top:12px;">Don't have an account? <a href="registration-form.php">Register</a></p>
</body>
</html>
