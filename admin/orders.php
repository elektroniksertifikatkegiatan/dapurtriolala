<?php
// File: admin/orders.php
include 'auth.php';
include '../config/database.php';

// --- LOGIKA UPDATE STATUS ---
if (isset($_POST['update_status'])) {
    $id = $_POST['order_id'];
    $status = $_POST['status'];
    
    $conn->query("UPDATE orders SET status='$status' WHERE id='$id'");
    
    if ($status == 'Selesai') {
        $orderData = $conn->query("SELECT * FROM orders WHERE id='$id'")->fetch_assoc();
        $phone = $orderData['customer_phone'];
        $name = $orderData['customer_name'];
        $invoiceUrl = "https://dapurtriolala.elinktech.id/admin/invoice.php?id=$id";
        
        $msg  = "Halo Kak *$name*, pesanan Anda di DAPUR TRIO LALA telah *SELESAI* diproses. ✅\n\n";
        $msg .= "Terima kasih! Berikut Invoice digital Anda:\n$invoiceUrl\n\n";
        $msg .= "Ditunggu pesanan Kue Basah & Nasi Kotaknya lagi! 🙏🍱";
        
        $phone = preg_replace('/^0/', '62', $phone);
        $waUrl = "https://wa.me/$phone?text=" . urlencode($msg);
        
        echo "<script>window.open('$waUrl', '_blank'); window.location='orders.php';</script>";
    } else {
        echo "<script>window.location='orders.php';</script>";
    }
}

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM orders WHERE id='{$_GET['delete']}'");
    header("Location: orders.php");
}

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Masuk - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-800">
    <?php include 'layout_sidebar.php'; ?>
    <main class="md:ml-64 p-8">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Pesanan Masuk</h2>
            <div class="flex gap-2">
                <a href="export_excel.php" class="bg-green-600 text-white px-4 py-2 rounded shadow font-bold text-sm">Excel</a>
                <a href="report_pdf.php" class="bg-red-600 text-white px-4 py-2 rounded shadow font-bold text-sm">PDF</a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-gray-800 text-white text-sm">
                        <tr>
                            <th class="p-4">Tgl Order</th>
                            <th class="p-4">Pelanggan</th>
                            <th class="p-4">Jadwal Kirim</th> <th class="p-4">Detail Produk</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        <?php while($row = $orders->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4">
                                <?= date('d M Y', strtotime($row['created_at'])) ?><br>
                                <span class="text-xs text-gray-400"><?= date('H:i', strtotime($row['created_at'])) ?></span>
                            </td>
                            <td class="p-4">
                                <div class="font-bold"><?= $row['customer_name'] ?></div>
                                <div class="text-xs text-gray-500"><?= $row['customer_phone'] ?></div>
                            </td>
                            
                            <td class="p-4 bg-orange-50">
                                <?php if($row['delivery_date']): ?>
                                    <div class="font-bold text-orange-800">📅 <?= date('d M Y', strtotime($row['delivery_date'])) ?></div>
                                    <div class="text-xs font-bold text-orange-600">⏰ <?= date('H:i', strtotime($row['delivery_time'])) ?></div>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>

                            <td class="p-4 text-sm max-w-xs truncate">
                                <?php 
                                if (!empty($row['order_details'])) {
                                    $items = json_decode($row['order_details'], true);
                                    if(is_array($items)){
                                        foreach($items as $item) echo "• {$item['name']} ({$item['qty']})<br>";
                                    }
                                }
                                ?>
                            </td>
                            
                            <td class="p-4 font-bold text-gray-800">
                                Rp <?= number_format($row['total_price'],0,',','.') ?>
                            </td>

                            <td class="p-4">
                                <form method="POST">
                                    <input type="hidden" name="update_status" value="1">
                                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" class="text-xs border rounded px-2 py-1 font-bold cursor-pointer <?= $row['status'] == 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>">
                                        <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Diproses" <?= $row['status'] == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                                        <option value="Dikirim" <?= $row['status'] == 'Dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                        <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                </form>
                            </td>
                            <td class="p-4 text-center flex justify-center gap-2">
                                <a href="invoice.php?id=<?= $row['id'] ?>" target="_blank" class="text-gray-600 hover:text-black" title="Invoice">🖨️</a>
                                <a href="orders.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus?')" class="text-red-400 hover:text-red-600" title="Hapus">🗑️</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>