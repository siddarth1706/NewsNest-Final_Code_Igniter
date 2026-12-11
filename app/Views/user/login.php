<!DOCTYPE html>
<html>
<head>
<title>User Login - NewsNest</title>
</head>
<body>
<h1>NEWSNEST</h1>
<hr>
<h2>User Login</h2>
<?php if (isset($success)) { ?>
<p><?= esc($success) ?></p>
<?php } ?>
<?php if (isset($error)) { ?>
<p><?= esc($error) ?></p>
<?php } ?>
<form action="<?= site_url('user/login') ?>" method="post">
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
<a href="<?= site_url('user/register') ?>">Create a New Account</a>
<br>
<br>
<a href="<?= site_url('/') ?>">Back to Home</a>
</body>
</html>
