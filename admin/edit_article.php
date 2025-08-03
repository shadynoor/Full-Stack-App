<?php
require 'session.php';
require 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$articleId = $_GET['id'];

// Fetch article details
$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $articleId);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    die("Article not found.");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $title_en = $_POST['title_en'];
    $title_ar = $_POST['title_ar'];
    $description = $_POST['description'];
    $description_en = $_POST['description_en'];
    $description_ar = $_POST['description_ar'];
    $meta_title = $_POST['meta_title'];
    $meta_description = $_POST['meta_description'];
    $slug = $_POST['slug'];

    // Check if a new file is uploaded
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $file = $_FILES['file'];
        $filename = basename($file['name']);
        $filepath = $uploadDir . $filename;

        // Delete old file if exists
        if (!empty($article['filepath']) && file_exists($article['filepath'])) {
            unlink($article['filepath']);
        }

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $stmt = $conn->prepare("UPDATE articles SET title = ?, title_en = ?, title_ar = ?, description = ?, description_en = ?, description_ar = ?, meta_title = ?, meta_description = ?, slug = ?, filename = ?, filepath = ? WHERE id = ?");
            $stmt->bind_param("sssssssssssi", $title, $title_en, $title_ar, $description, $description_en, $description_ar, $meta_title, $meta_description, $slug, $filename, $filepath, $articleId);
        } else {
            echo "Error uploading new file.";
            exit();
        }
    } else {
        $stmt = $conn->prepare("UPDATE articles SET title = ?, title_en = ?, title_ar = ?, description = ?, description_en = ?, description_ar = ?, meta_title = ?, meta_description = ?, slug = ? WHERE id = ?");
        $stmt->bind_param("sssssssssi", $title, $title_en, $title_ar, $description, $description_en, $description_ar, $meta_title, $meta_description, $slug, $articleId);
    }

    if ($stmt->execute()) {
        header("Location: articles.php");
        exit();
    } else {
        echo "Error updating article.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Article</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($article['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Title (English)</label>
            <input type="text" name="title_en" class="form-control" value="<?= htmlspecialchars($article['title_en']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Title (Arabic)</label>
            <input type="text" name="title_ar" class="form-control" value="<?= htmlspecialchars($article['title_ar']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($article['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Description (English)</label>
            <textarea name="description_en" class="form-control" required><?= htmlspecialchars($article['description_en']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Description (Arabic)</label>
            <textarea name="description_ar" class="form-control" required><?= htmlspecialchars($article['description_ar']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($article['meta_title']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control"><?= htmlspecialchars($article['meta_description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($article['slug']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Upload New File</label>
            <input type="file" name="file" class="form-control">
            <?php if (!empty($article['filepath'])) : ?>
                <p>Current File: <a href="<?= $article['filepath'] ?>" download><?= $article['filename'] ?></a></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Update Article</button>
        <a href="articles.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
