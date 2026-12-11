<!DOCTYPE html>
<html>
<head>
<title>Admin Login - NewsNest</title>
</head>
<body>
<h1>NEWSNEST</h1>
<hr>
<h2>Admin Login</h2>
<?php if (isset($error)) { ?>
<p><?= esc($error) ?></p>
<?php } ?>
<form action="<?= site_url('login') ?>" method="post">
<?= csrf_field() ?>
<label>Username:</label>
<br>
<br>
<input type="text" name="username" required>
<br>
<br>
<label>Password:</label>
<br>
<br>
<input type="password" name="password" required>
<br>
<br>
<button type="submit">Login</button>
</form>
<br>
<a href="<?= site_url('/') ?>">Back to Home</a>
</body>
</html>
