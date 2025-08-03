<?php
require 'session.php'; // Ensure user is logged in
require 'db.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $title_en = $_POST['title_en'] ?? '';
    $title_ar = $_POST['title_ar'] ?? '';
    $description = $_POST['description'] ?? '';
    $description_en = $_POST['description_en'] ?? '';
    $description_ar = $_POST['description_ar'] ?? '';
    $meta_title = $_POST['meta_title'] ?? '';
    $meta_description = $_POST['meta_description'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $uploadDir = 'uploads/';
    $filename = null;
    $filepath = null;

    // Handle file upload if a file is selected
    if (!empty($_FILES['file']['name'])) {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $file = $_FILES['file'];
        $filename = basename($file['name']);
        $filepath = $uploadDir . $filename;
        
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            die("Error uploading file.");
        }
    }

    // Insert article data into the database
    $stmt = $conn->prepare("INSERT INTO articles (title, title_en, title_ar, description, description_en, description_ar, meta_title, meta_description, slug, filename, filepath) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $title, $title_en, $title_ar, $description, $description_en, $description_ar, $meta_title, $meta_description, $slug, $filename, $filepath);
    
    if ($stmt->execute()) {
        header("Location: articles.php"); // Redirect to articles list
        exit();
    } else {
        echo "Error saving article.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add a New Article</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" >
        </div>
        <div class="mb-3">
            <label class="form-label">Title (English)</label>
            <input type="text" name="title_en" class="form-control" >
        </div>
        <div class="mb-3">
            <label class="form-label">Title (Arabic)</label>
            <input type="text" name="title_ar" class="form-control" >
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" ></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Description (English)</label>
            <textarea name="description_en" class="form-control" ></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Description (Arabic)</label>
            <textarea name="description_ar" class="form-control" ></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" >
        </div>
        <div class="mb-3">
            <label class="form-label">Upload File (Optional)</label>
            <input type="file" name="file" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save Article</button>
    </form>
</div>
</body>
</html>
