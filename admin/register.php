<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        // echo "Registration successful! <a href='login.php'>Login</a>";
        header("Location: http://file.test/login.php");
    } else {
        echo "Error: Username may already exist.";
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-12 ">
            <h1 class="mb-4">Register</h1>
            <form action="" method="post">
                <input type="text" name="username" placeholder="Username" required class="form-control form-control-lg">
                <input type="password" name="password" placeholder="Password" class="form-control form-control-lg my-3" required>
                <button type="submit" class="btn btn-primary mb-3">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>
