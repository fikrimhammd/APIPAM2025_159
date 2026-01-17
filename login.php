<?php
include 'koneksi.php';

$username = $_POST['email'] ?? ''; // App still sends 'email' field, we map it to 'username'
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Username and password are required"]);
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");

if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
    echo json_encode(["status" => "success", "message" => "Login successful", "user" => $user]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid email or password"]);
}
?>
