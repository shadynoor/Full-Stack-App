<?php
require './db.php'; // Adjust the path if needed

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

// Get all articles with additional fields
$sql = "SELECT id, title, title_en, title_ar, description, description_en, description_ar, 
               meta_title, meta_description, slug, filename, filepath, uploaded_at 
        FROM articles 
        ORDER BY uploaded_at DESC";
        
$result = $conn->query($sql);

$articles = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
}

// Return JSON response
echo json_encode(["status" => "success", "articles" => $articles], JSON_PRETTY_PRINT);
?>
