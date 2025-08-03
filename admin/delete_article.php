<?php
require 'session.php';
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $articleId = $_POST['id'];

    // Get the file path
    $stmt = $conn->prepare("SELECT filepath FROM articles WHERE id = ?");
    $stmt->bind_param("i", $articleId);
    $stmt->execute();
    $stmt->bind_result($filepath);
    $stmt->fetch();
    $stmt->close();

    // Delete the file if it exists
    if ($filepath && file_exists($filepath)) {
        unlink($filepath);
    }

    // Delete the article
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->bind_param("i", $articleId);
    
    if ($stmt->execute()) {
        header("Location: articles.php");
        exit();
    } else {
        echo "Error deleting article.";
    }
}
?>
