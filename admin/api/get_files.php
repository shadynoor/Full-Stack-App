<?php
require './db.php'; // Adjust the path if needed

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch uploaded files
$sql = "SELECT id, filename, filepath FROM files ORDER BY uploaded_at DESC";
$result = $conn->query($sql);

$files = [];
while ($row = $result->fetch_assoc()) {
    $files[] = $row;
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($files);

$conn->close();
?>
