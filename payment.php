<?php
// File: payment.php
include 'config/database.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$query = $conn->query("SELECT * FROM orders WHERE id='$id'");
$order = $query->fetch_assoc();

if (!$order) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// FORMAT TANGGAL UNTUK WA
$tgl_kirim = date('d F Y', strtotime($order['delivery_date']));
$jam_kirim = $order['delivery_time'];

// --- LOGIKA PESAN WHATSAPP ---
$invoice_no = "INV-" . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
$nama_pemesan = $order['customer_name'];
$total_bayar = "Rp " . number_format($order['total_price'], 0, ',', '.');
$alamat = $order['customer_address']; 

$list_produk = "";
if (!empty($order['order_details'])) {
    $items = json_decode($order['order_details'], true);
    if (is_array($items)) {
        foreach ($items as $item) {
            $list_produk .= "- " . $item['name'] . ": " . $item['qty'] . " pcs\n";
        }
    }
}

// PESAN UPDATE DENGAN TANGGAL PENGIRIMAN
$pesan  = "Halo Admin DAPUR TRIO LALA, saya ingin konfirmasi pembayaran.\n\n";
$pesan .= "*No Invoice:* $invoice_no\n";
$pesan .= "*Nama:* $nama_pemesan\n";
$pesan .= "*Alamat:* $alamat\n";
$pesan .= "*Jadwal Kirim:* $tgl_kirim, Pukul $jam_kirim\n"; // Menambahkan Jadwal
$pesan .= "*Total Transfer:* $total_bayar\n\n";
$pesan .= "*Detail Pesanan:*\n";
$pesan .= $list_produk;
$pesan .= "\nMohon segera diproses ya. Berikut bukti transfer saya (kirim foto). Terima kasih! 🙏";

$pesan_encoded = urlencode($pesan);
$link_wa = "https://wa.me/62881037578447?text=$pesan_encoded";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - DAPUR TRIO LALA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="bg-orange-600 p-6 text-center text-white">
            <h2 class="text-2xl font-bold mb-1">Menunggu Pembayaran</h2>
            <p class="text-sm opacity-90">Selesaikan langkah ini agar pesanan Anda diproses</p>
        </div>

        <div class="p-6 space-y-6">
            <div class="text-center">
                <p class="text-gray-500 text-sm mb-1">Total Tagihan Anda</p>
                <h1 class="text-4xl font-bold text-gray-800"><?= $total_bayar ?></h1>
                <div class="inline-block bg-gray-100 rounded-full px-4 py-1 mt-3 mb-4">
                    <span class="text-xs font-mono text-gray-500">ID Pesanan: #<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></span>
                </div>
                
                <div class="bg-orange-50 border border-orange-100 p-3 rounded-lg mb-4 text-left">
                    <p class="text-xs text-orange-800 font-bold uppercase tracking-wide mb-1">Jadwal Pengiriman:</p>
                    <p class="text-sm font-semibold text-gray-800">📅 <?= $tgl_kirim ?></p>
                    <p class="text-sm font-semibold text-gray-800">⏰ Pukul <?= $jam_kirim ?> WITA</p>
                </div>

                <p class="text-gray-700 font-medium text-sm">
                    Silakan lakukan pembayaran transfer ke rekening resmi kami berikut ini:
                </p>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 relative shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" class="h-6">
                    <div>
                        <p class="text-xs text-blue-800 font-bold">BANK BCA</p>
                        <p class="text-xs text-blue-600">A.N ENDA NUR AJIBAH</p>
                    </div>
                </div>
                
                <div class="flex justify-between items-center bg-white rounded-lg p-3 border border-blue-200">
                    <span id="rekNum" class="font-mono font-bold text-gray-700 tracking-wider text-lg">6690388713</span>
                    <button onclick="copyToClipboard()" class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center gap-1 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        Salin
                    </button>
                </div>
                <p id="copyAlert" class="text-xs text-green-600 mt-2 hidden text-center font-bold">Nomor rekening berhasil disalin!</p>
            </div>

            <div class="space-y-3 pt-2">
                <a href="<?= $link_wa ?>" target="_blank" class="block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl text-center shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.516-.173-.009-.371-.009-.57-.009-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Konfirmasi Pembayaran
                </a>
            </div>
        </div>
    </div>
    <script>
        function copyToClipboard() {
            var num = document.getElementById("rekNum").innerText;
            navigator.clipboard.writeText(num).then(function() {
                var alert = document.getElementById("copyAlert");
                alert.classList.remove("hidden");
                setTimeout(function() { alert.classList.add("hidden"); }, 3000);
            });
        }
    </script>
</body>
</html>