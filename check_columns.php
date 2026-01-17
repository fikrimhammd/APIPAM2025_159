<?php
include 'koneksi.php';
$table = $_GET['table'] ?? 'users';
$query = mysqli_query($conn, "DESCRIBE $table");
$columns = [];
while($row = mysqli_fetch_assoc($query)) {
    $columns[] = $row;
}
echo json_encode($columns);
?>
