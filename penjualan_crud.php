<?php
include 'koneksi.php';

$action = $_GET['action'] ?? '';

if ($action == 'list') {
    $query = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY tanggal DESC");
    $result = array();
    while($row = mysqli_fetch_assoc($query)){
        $result[] = $row;
    }
    echo json_encode($result);
} elseif ($action == 'add') {
    $total = $_POST['total_harga'] ?? '';
    $items = $_POST['items'] ?? '[]'; 
    
    $items_array = json_decode($items, true);
    
    mysqli_begin_transaction($conn);
    try {
        $now = date('Y-m-d H:i:s');
        mysqli_query($conn, "INSERT INTO penjualan (tanggal, total) VALUES ('$now', '$total')");
        $id_penjualan = mysqli_insert_id($conn);
        
        foreach ($items_array as $item) {
            $id_produk = $item['id_produk'];
            $qty = $item['jumlah'];
            $subtotal = $item['harga'] * $qty;
            
            mysqli_query($conn, "INSERT INTO penjualan_detail (penjualan_id, produk_id, qty, subtotal) VALUES ('$id_penjualan', '$id_produk', '$qty', '$subtotal')");
            
            // Update Stok
            mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id = '$id_produk'");
        }
        
        mysqli_commit($conn);
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>
