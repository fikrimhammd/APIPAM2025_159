<?php
include 'koneksi.php';

$username = $_POST['nama'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

$query = mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");

if ($query) {
    echo json_encode(["status" => "success", "message" => "User registered successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Registration failed: " . mysqli_error($conn)]);
}
?>
