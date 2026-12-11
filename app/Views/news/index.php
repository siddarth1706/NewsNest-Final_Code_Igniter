<!DOCTYPE html>
<html>
<head>
<title>NewsNest - Latest News</title>
</head>
<body>
<h1>NEWSNEST</h1>
<p>Your Daily News Source</p>
<hr>
<a href="<?= site_url('/') ?>">Home</a>
|
<?php if ($isAdmin) { ?>
<a href="<?= site_url('news/create') ?>">Add News</a>
|
<a href="<?= site_url('logout') ?>">Admin Logout</a>
<p>Logged in as Admin: <?= esc(session()->get('username')) ?></p>
<?php } else { ?>
<a href="<?= site_url('login') ?>">Admin Login</a>
<?php } ?>
|
<?php if (session()->get('userIsLoggedIn')) { ?>
<a href="<?= site_url('user/logout') ?>">User Logout</a>
<p>Logged in as User: <?= esc(session()->get('user_username')) ?></p>
<?php } else { ?>
<a href="<?= site_url('user/login') ?>">User Login</a>
|
<a href="<?= site_url('user/register') ?>">Create Account</a>
<?php } ?>
<hr>
<h2>Latest Headlines</h2>
<?php if (!empty($articles)) { ?>
<?php foreach ($articles as $article) { ?>
<?php
$short = substr($article['content'], 0, 150);
?>
<h3><?= esc($article['title']) ?></h3>
<p>
<?= esc($short) ?>
<?php if (strlen($article['content']) > 150) { ?>
...
<?php } ?>
</p>
<p>Published: <?= esc($article['created_at']) ?></p>
<a href="<?= site_url('news/' . $article['id']) ?>">Read More</a>
<hr>
<?php } ?>
<?php } else { ?>
<p>No news articles available.</p>
<?php } ?>
</body>
</html>
