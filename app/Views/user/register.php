<!DOCTYPE html>
<html>
<head>
<title>Create Account - NewsNest</title>
</head>
<body>
<h1>NEWSNEST</h1>
<hr>
<h2>Create User Account</h2>
<?= validation_list_errors() ?>
<form action="<?= site_url('user/register') ?>" method="post">
<?= csrf_field() ?>
<label>Username:</label>
<br>
<br>
<input type="text" name="username" value="<?= set_value('username') ?>" required>
<br>
<br>
<label>Email:</label>
<br>
<br>
<input type="email" name="email" value="<?= set_value('email') ?>" required>
<br>
<br>
<label>Password:</label>
<br>
<br>
<input type="password" name="password" required>
<br>
<br>
<label>Confirm Password:</label>
<br>
<br>
<input type="password" name="confirm_password" required>
<br>
<br>
<button type="submit">Create Account</button>
</form>
<br>
<a href="<?= site_url('user/login') ?>">Already have an account? Login</a>
<br>
<br>
<a href="<?= site_url('/') ?>">Back to Home</a>
</body>
</html>
