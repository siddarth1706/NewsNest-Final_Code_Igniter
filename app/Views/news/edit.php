<!DOCTYPE html>
<html>
<head>
<title>Edit Article - NewsNest</title>
</head>
<body>
<h1>NEWSNEST</h1>
<hr>
<a href="<?= site_url('/') ?>">Home</a>
|
<a href="<?= site_url('logout') ?>">Logout</a>
<hr>
<h2>Edit News Article</h2>
<?= validation_list_errors() ?>
<form action="<?= site_url('news/' . $article['id'] . '/update') ?>" method="post">
<?= csrf_field() ?>
<label>Article Title:</label>
<br>
<br>
<input type="text" name="title" value="<?= set_value('title', $article['title']) ?>" required>
<br>
<br>
<label>Article Content:</label>
<br>
<br>
<textarea name="content" rows="12" cols="60" required><?= set_value('content', $article['content']) ?></textarea>
<br>
<br>
<button type="submit">Update Article</button>
</form>
<br>
<a href="<?= site_url('news/' . $article['id']) ?>">Cancel</a>
</body>
</html>
