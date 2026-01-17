<?php
include 'koneksi.php'; // Buat file koneksi.php standar
$query = mysqli_query($conn, "SELECT * FROM barang");
$result = array();
while($row = mysqli_fetch_assoc($query)){
    $result[] = $row;
}
echo json_encode($result);
?>