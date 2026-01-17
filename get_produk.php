<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM produk");
$result = array();
while($row = mysqli_fetch_assoc($query)){
    $result[] = $row;
}
echo json_encode($result);
?>
