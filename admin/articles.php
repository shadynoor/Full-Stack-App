<?php
require 'session.php';
require 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Pagination settings
$limit = 5; // Number of articles per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search query
if (!empty($search)) {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM articles WHERE title LIKE ? OR description LIKE ? OR title_en LIKE ? OR title_ar LIKE ?");
    $searchTerm = "%$search%";
    $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
} else {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM articles");
}
$stmt->execute();
$stmt->bind_result($totalRows);
$stmt->fetch();
$stmt->close();

$totalPages = ceil($totalRows / $limit);

// Fetch articles with pagination
if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM articles WHERE title LIKE ? OR description LIKE ? OR title_en LIKE ? OR title_ar LIKE ? ORDER BY uploaded_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ssssii", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
} else {
    $stmt = $conn->prepare("SELECT * FROM articles ORDER BY uploaded_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">White Cubes Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="index.php">Files</a>
        </li>
        <li class="nav-item"> 
          <a class="nav-link active" href="articles.php">Articles</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2>Articles</h2>
    
    <!-- Search Form -->
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search articles..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="articles.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <a href="add_article.php" class="btn btn-success mb-3">Add New Article</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Title (EN)</th>
                <th>Title (AR)</th>
                <th>Description</th>
                <th>Description (EN)</th>
                <th>Description (AR)</th>
                <th>Meta Title</th>
                <th>Meta Description</th>
                <th>Slug</th>
                <th>File</th>
                <th>Uploaded At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['title_en']) ?></td>
                    <td><?= htmlspecialchars($row['title_ar']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= htmlspecialchars($row['description_en']) ?></td>
                    <td><?= htmlspecialchars($row['description_ar']) ?></td>
                    <td><?= htmlspecialchars($row['meta_title']) ?></td>
                    <td><?= htmlspecialchars($row['meta_description']) ?></td>
                    <td><?= htmlspecialchars($row['slug']) ?></td>
                    <td>
                        <?php if ($row['filepath']): ?>
                            <a href="<?= $row['filepath'] ?>" download><?= $row['filename'] ?></a>
                        <?php else: ?>
                            No File
                        <?php endif; ?>
                    </td>
                    <td><?= $row['uploaded_at'] ?></td>
                    <td>
                        <a href="edit_article.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <form action="delete_article.php" method="post" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
