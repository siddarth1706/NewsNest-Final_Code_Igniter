<!DOCTYPE html>
<html>
<head>
<title>Add News - NewsNest</title>
</head>
<body>
<h1>NEWSNEST</h1>
<hr>
<a href="<?= site_url('/') ?>">Home</a>
<hr>
<h2>Publish a News Article</h2>
<?= validation_list_errors() ?>
<form action="<?= site_url('news/store') ?>" method="post">
<?= csrf_field() ?>
<label>Article Title:</label>
<br>
<br>
<input type="text" name="title" value="<?= set_value('title') ?>" required>
<br>
<br>
<label>Article Content:</label>
<br>
<br>
<textarea name="content" rows="12" cols="60" required><?= set_value('content') ?></textarea>
<br>
<br>
<button type="submit">Publish Article</button>
</form>
<br>
<a href="<?= site_url('/') ?>">Cancel</a>
</body>
</html>
