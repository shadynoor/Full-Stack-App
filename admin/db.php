<?php
// Database connection
// $host = 'localhost'; // Database host
// $dbname = 'file_upload_app'; // Database name
$dbname = 'whitecubescom_file_upload_app'; // Database name
$username = 'root'; // Database username
// $password = 'shady2010'; // Database password
$username = 'whitecubescom'; // Database username
$password = 'S@her456'; // Database password


$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
