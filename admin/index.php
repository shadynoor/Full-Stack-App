<?php
require 'session.php'; // Protect the page
require 'db.php';

// Pagination settings
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$searchQuery = $search ? " WHERE filename LIKE ?" : "";

// Get total file count
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM files $searchQuery");
if ($search) {
    $searchTerm = "%$search%";
    $stmt->bind_param("s", $searchTerm);
}
$stmt->execute();
$result = $stmt->get_result();
$totalFiles = $result->fetch_assoc()['total'];
$totalPages = ceil($totalFiles / $limit);

// Fetch files
$query = "SELECT * FROM files $searchQuery ORDER BY uploaded_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
if ($search) {
    $stmt->bind_param("sii", $searchTerm, $limit, $offset);
} else {
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$files = $stmt->get_result();

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $file = $_FILES['file'];
    $originalName = basename($file['name']);
    $customName = trim($_POST['custom_filename']); // Get custom filename
    $filename = $customName ? $customName . "." . pathinfo($originalName, PATHINFO_EXTENSION) : $originalName;
    $filepath = $uploadDir . $filename;
    $filetype = $file['type'];
    $filesize = $file['size'];

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $stmt = $conn->prepare("INSERT INTO files (filename, filepath, filetype, filesize) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $filename, $filepath, $filetype, $filesize);
        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo "Error saving file data.";
        }
    } else {
        echo "Error uploading file.";
    }
}

// Handle file deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $fileId = $_POST['delete_id'];

    // Get file path
    $stmt = $conn->prepare("SELECT filepath FROM files WHERE id = ?");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();
    $stmt->bind_result($filepath);
    $stmt->fetch();
    $stmt->close();

    if (file_exists($filepath)) {
        unlink($filepath);
    }

    $stmt = $conn->prepare("DELETE FROM files WHERE id = ?");
    $stmt->bind_param("i", $fileId);
    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error deleting file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload App</title>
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
          <a class="nav-link active" aria-current="page" href="index.php">Files</a>
        </li>
        <li class="nav-item"> 
          <a class="nav-link" href="articles.php">Articles</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
    <h2 class="mt-3">Welcome, <?= $_SESSION['username'] ?> | <a href="logout.php" class="btn btn-danger btn-sm">Logout</a></h2>

    <h2 class="mt-3">Upload a File</h2>
    <form action="" method="post" enctype="multipart/form-data" class="input-groups">
        <input type="file" name="file" required class="form-control w-100 mb-3 mt-4">
        <input type="text" name="custom_filename" class="form-control" placeholder="Enter custom filename (optional)">
        <button class="btn btn-outline-secondary mt-3">Upload</button>
    </form>

    <!-- Search Form -->
    <form action="" method="get" class="mt-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by filename..." value="<?= htmlspecialchars($search) ?>" oninput="resetPage(this)">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    <h2 class="mt-4">Uploaded Files</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Filename</th>
                <th>Preview</th>
                <th>Size</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $totalSize = 0;
            while ($row = $files->fetch_assoc()) {
                $totalSize += $row['filesize'];
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td><a href='" . $row['filepath'] . "' download>" . $row['filename'] . "</a></td>";
                echo "<td><img src='" . $row['filepath'] . "' width='80' height='80'></td>";
                echo "<td>" . round($row['filesize'] / 1024, 2) . " KB</td>";
                echo "<td class='d-flex gap-2 flex-wrap'>
                    <form method='post' style='display:inline-block;'>
                        <input type='hidden' name='delete_id' value='" . $row['id'] . "'>
                        <button type='submit' class='btn btn-danger btn-sm'>Delete</button>
                    </form>
                    <a class='btn btn-primary btn-sm' href='" . $row['filepath'] . "' download>Download</a>
                </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Total Size</strong></td>
                <td><strong><?= round($totalSize / 1024, 2) ?> KB</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <!-- Pagination -->
    <nav class="d-flex justify-content-center">
        <ul class="pagination">
            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">Previous</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<script>
    function resetPage(input) {
        if (input.value.length == 0) {
            window.location.href = "?search=";
        }
    }

    fetch('api/articles.php')
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error(error));

    fetch('api/get_files.php')
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error(error));

</script>


</body>
</html>
