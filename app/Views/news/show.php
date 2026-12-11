<!DOCTYPE html>
<html>
<head>
<title><?= esc($article['title']) ?> - NewsNest</title>
</head>
<body>
<h1>NEWSNEST</h1>
<hr>
<a href="<?= site_url('/') ?>">Home</a>
|
<?php if ($isAdmin) { ?>
<a href="<?= site_url('logout') ?>">Admin Logout</a>
<?php } else { ?>
<a href="<?= site_url('login') ?>">Admin Login</a>
<?php } ?>
<hr>
<h2><?= esc($article['title']) ?></h2>
<p>Published: <?= esc($article['created_at']) ?></p>
<hr>
<p><?= esc($article['content']) ?></p>
<hr>
<?php if ($isAdmin) { ?>
<a href="<?= site_url('news/' . $article['id'] . '/edit') ?>">Edit Article</a>
<br>
<br>
<a href="<?= site_url('news/' . $article['id'] . '/delete') ?>">Delete Article</a>
<?php } ?>
<br>
<br>
<a href="<?= site_url('/') ?>">Back to Home</a>
</body>
</html>
