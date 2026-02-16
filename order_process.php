<?php
// File: order_process.php
include 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil Data Pelanggan (termasuk Tanggal & Jam)
    $nama = $conn->real_escape_string($_POST['nama']);
    $wa = $conn->real_escape_string($_POST['whatsapp']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    
    // TANGKAP INPUT BARU
    $tgl_kirim = $conn->real_escape_string($_POST['tanggal_kirim']);
    $jam_kirim = $conn->real_escape_string($_POST['jam_kirim']);

    $qty_data = $_POST['qty']; 

    // 2. Variabel Hitungan
    $total_harga = 0;
    $total_modal = 0; 
    $total_profit = 0; 
    $detail_order = [];

    // 3. Loop Produk
    foreach ($qty_data as $code => $qty) {
        $qty = (int)$qty;
        if ($qty > 0) {
            $code = $conn->real_escape_string($code);
            $prod = $conn->query("SELECT name, price, capital_price, image FROM products WHERE code='$code'")->fetch_assoc();
            
            if ($prod) {
                $subtotal = $prod['price'] * $qty;
                $subtotal_modal = $prod['capital_price'] * $qty;
                
                $total_harga += $subtotal;
                $total_modal += $subtotal_modal;
                
                $detail_order[] = [
                    'code' => $code,
                    'name' => $prod['name'],
                    'qty' => $qty,
                    'price' => $prod['price'],
                    'modal' => $prod['capital_price'],
                    'subtotal' => $subtotal
                ];
            }
        }
    }

    $total_profit = $total_harga - $total_modal;

    // 4. Simpan ke Database
    if ($total_harga > 0) {
        $json_details = json_encode($detail_order);
        
        // QUERY UPDATE: Masukkan delivery_date dan delivery_time
        $sql = "INSERT INTO orders (customer_name, customer_phone, customer_address, total_price, profit, order_details, status, delivery_date, delivery_time, created_at) 
                VALUES ('$nama', '$wa', '$alamat', '$total_harga', '$total_profit', '$json_details', 'Pending', '$tgl_kirim', '$jam_kirim', NOW())";

        if ($conn->query($sql) === TRUE) {
            $order_id = $conn->insert_id;
            header("Location: payment.php?id=$order_id");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "<script>alert('Keranjang masih kosong!'); window.location='index.php#produk';</script>";
    }
} else {
    header("Location: index.php");
}
?>