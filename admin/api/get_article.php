<?php
require './db.php'; // Adjust path if needed

header("Content-Type: application/json");

if (!isset($_GET['slug'])) {
    echo json_encode(["error" => "Article not found"]);
    exit;
}

$slug = $_GET['slug'];

$stmt = $conn->prepare("SELECT * FROM articles WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["error" => "Article not found"]);
    exit;
}

$article = $result->fetch_assoc();
echo json_encode($article);
?>