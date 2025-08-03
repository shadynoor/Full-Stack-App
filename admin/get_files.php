<?php
// Database connection
$host = 'localhost'; // Database host
$dbname = 'file_upload_app'; // Database name
// $dbname = 'whitecubescom_file_upload_app'; // Database name
$username = 'root'; // Database username
$password = 'shady2010'; // Database password
// $username = 'whitecubescom'; // Database username
// $password = 'S@her456'; // Database password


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
