<!DOCTYPE html>
<html>
<head>
<title>Delete Article - NewsNest</title>
</head>
<body>
<h1>NEWSNEST</h1>
<hr>
<a href="<?= site_url('/') ?>">Home</a>
|
<a href="<?= site_url('logout') ?>">Admin Logout</a>
<hr>
<h2>Delete Article</h2>
<p>Are you sure you want to permanently delete this article?</p>
<h3><?= esc($article['title']) ?></h3>
<p><?= esc($article['content']) ?></p>
<hr>
<form action="<?= site_url('news/' . $article['id'] . '/delete') ?>" method="post">
<?= csrf_field() ?>
<button type="submit">Yes, Delete Article</button>
</form>
<br>
<a href="<?= site_url('news/' . $article['id']) ?>">Cancel</a>
</body>
</html>
