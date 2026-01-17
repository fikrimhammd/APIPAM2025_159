<?php
include 'koneksi.php';

$action = $_GET['action'] ?? '';

if ($action == 'list') {
    $query = mysqli_query($conn, "SELECT * FROM produk");
    $result = array();
    while($row = mysqli_fetch_assoc($query)){
        $result[] = $row;
    }
    echo json_encode($result);
} elseif ($action == 'add') {
    $nama = $_POST['nama'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';
    $query = mysqli_query($conn, "INSERT INTO produk (nama, harga, stok) VALUES ('$nama', '$harga', '$stok')");
    echo json_encode(["status" => $query ? "success" : "error"]);
} elseif ($action == 'update') {
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';
    $query = mysqli_query($conn, "UPDATE produk SET nama='$nama', harga='$harga', stok='$stok' WHERE id='$id'");
    echo json_encode(["status" => $query ? "success" : "error"]);
} elseif ($action == 'delete') {
    $id = $_POST['id'] ?? '';
    $query = mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    echo json_encode(["status" => $query ? "success" : "error"]);
}
?>
