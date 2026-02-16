<?php
// File: admin/dashboard.php
include 'auth.php';
include '../config/database.php';

// --- LOGIKA DATA REAL-TIME ---

// 1. Pengunjung
$today = date('Y-m-d');
$visit_today = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE access_date = '$today'")->fetch_assoc()['c'];
$visit_total = $conn->query("SELECT COUNT(*) as c FROM visitors")->fetch_assoc()['c'];

// 2. Keuangan (Hanya pesanan berstatus 'Selesai' yang dihitung)
$sql_finance = "SELECT 
    COALESCE(SUM(total_price), 0) as omset_total,
    COALESCE(SUM(profit), 0) as profit_total,
    COALESCE(SUM(CASE WHEN DATE(created_at) = '$today' THEN total_price ELSE 0 END), 0) as omset_today
    FROM orders WHERE status = 'Selesai'"; 

$finance = $conn->query($sql_finance)->fetch_assoc();
$omset_total = $finance['omset_total'];
$profit_total = $finance['profit_total'];
$omset_today = $finance['omset_today'];

// Fallback untuk data lama jika profit masih 0
if ($profit_total == 0 && $omset_total > 0) {
    $profit_total = $omset_total / 2;
}
$modal_total = $omset_total - $profit_total; 

// 3. LOGIKA PRODUK TERJUAL (DINAMIS - MEMBACA JSON)
$sold_products = [];
$query_sold = $conn->query("SELECT order_details, qty_cumi, qty_bawang FROM orders WHERE status = 'Selesai'");

while ($row = $query_sold->fetch_assoc()) {
    // Cek apakah order menggunakan sistem baru (JSON)
    if (!empty($row['order_details'])) {
        $details = json_decode($row['order_details'], true);
        if (is_array($details)) {
            foreach ($details as $item) {
                $p_name = $item['name'];
                $p_qty = $item['qty'];
                
                if (isset($sold_products[$p_name])) {
                    $sold_products[$p_name] += $p_qty;
                } else {
                    $sold_products[$p_name] = $p_qty;
                }
            }
        }
    } else {
        // Fallback untuk data legacy (Kolom qty_cumi & qty_bawang)
        if ($row['qty_cumi'] > 0) {
            $n = "Sambal Cumi";
            $sold_products[$n] = ($sold_products[$n] ?? 0) + $row['qty_cumi'];
        }
        if ($row['qty_bawang'] > 0) {
            $n = "Sambal Bawang";
            $sold_products[$n] = ($sold_products[$n] ?? 0) + $row['qty_bawang'];
        }
    }
}

// Urutkan produk dari yang terlaris
arsort($sold_products);

// Siapkan data untuk Grafik Donat
$prod_labels = array_keys($sold_products);
$prod_data = array_values($sold_products);

// Warna-warni untuk grafik (Palette)
$chart_colors = ['#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6', '#EC4899', '#6366F1'];

// 4. Total Pesanan (Semua status)
$total_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];

// --- DATA GRAFIK HISTORI (7 Hari Terakhir) ---
$dates = [];
$chart_visits = [];
$chart_orders = [];
$chart_revenue = [];

for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('d M', strtotime($d));
    
    // Visit
    $chart_visits[] = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE access_date = '$d'")->fetch_assoc()['c'];
    
    // Order
    $chart_orders[] = $conn->query("SELECT COUNT(*) as c FROM orders WHERE DATE(created_at) = '$d'")->fetch_assoc()['c'];
    
    // Revenue (Selesai)
    $chart_revenue[] = $conn->query("SELECT COALESCE(SUM(total_price), 0) as c FROM orders WHERE status='Selesai' AND DATE(created_at) = '$d'")->fetch_assoc()['c'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Dapur Trio Lala</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-800">
    
    <?php include 'layout_sidebar.php'; ?>

    <main class="md:ml-64 p-8 transition-all duration-300">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4">Dashboard Utama</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-blue-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Total Pengunjung</p>
                <div class="flex justify-between items-end mt-2">
                    <span class="text-3xl font-bold text-gray-800"><?= number_format($visit_total) ?></span>
                    <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded font-bold">+<?= $visit_today ?> Hari ini</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-green-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Total Pendapatan (Lunas)</p>
                <div class="flex justify-between items-end mt-2">
                    <span class="text-3xl font-bold text-gray-800">Rp <?= number_format($omset_total, 0, ',', '.') ?></span>
                </div>
                <p class="text-xs text-gray-400 mt-2">Hari ini: <span class="text-green-600 font-bold">Rp <?= number_format($omset_today, 0, ',', '.') ?></span></p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-yellow-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Keuntungan Bersih</p>
                <span class="text-3xl font-bold text-gray-800 block mt-2">Rp <?= number_format($profit_total, 0, ',', '.') ?></span>
                <p class="text-xs text-yellow-600 mt-2 font-bold">Profit Margin</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-red-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Total Modal</p>
                <span class="text-3xl font-bold text-gray-800 block mt-2">Rp <?= number_format($modal_total, 0, ',', '.') ?></span>
                <p class="text-xs text-red-600 mt-2 font-bold">Pengeluaran Pokok</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">Grafik Kunjungan (7 Hari)</h3>
                <canvas id="chartVisits"></canvas>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">Grafik Pesanan Masuk</h3>
                <canvas id="chartOrders"></canvas>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center">
                <h3 class="font-bold text-gray-700 mb-4 w-full">Komposisi Penjualan (Pcs)</h3>
                <div class="w-2/3">
                    <?php if(empty($prod_data)): ?>
                        <p class="text-center text-gray-400 text-sm py-10">Belum ada data penjualan selesai.</p>
                    <?php else: ?>
                        <canvas id="chartProducts"></canvas>
                    <?php endif; ?>
                </div>
                
                <div class="mt-6 text-center w-full">
                    <div class="flex flex-wrap justify-center gap-3">
                    <?php 
                    $i = 0;
                    foreach($sold_products as $name => $qty): 
                        $color = $chart_colors[$i % count($chart_colors)];
                        $i++;
                    ?>
                        <span class="text-xs font-bold px-2 py-1 rounded bg-gray-100 border border-gray-200 text-gray-600">
                            <span style="color: <?= $color ?>;">●</span> <?= $name ?>: <b><?= $qty ?></b>
                        </span>
                    <?php endforeach; ?>
                    </div>
                    <p class="text-xs text-gray-400 italic mt-3">*Dari pesanan berstatus 'Selesai'</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">Tren Pendapatan</h3>
                <canvas id="chartRevenue"></canvas>
            </div>
        </div>

    </main>

    <script>
        const labels = <?= json_encode($dates) ?>;
        
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.color = '#64748B';

        new Chart(document.getElementById('chartVisits'), {
            type: 'line',
            data: { 
                labels: labels, 
                datasets: [{ 
                    label: 'Pengunjung', 
                    data: <?= json_encode($chart_visits) ?>, 
                    borderColor: '#3B82F6', 
                    backgroundColor: 'rgba(59, 130, 246, 0.1)', 
                    borderWidth: 3, 
                    tension: 0.4, 
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff'
                }] 
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } }
        });

        new Chart(document.getElementById('chartOrders'), {
            type: 'bar',
            data: { 
                labels: labels, 
                datasets: [{ 
                    label: 'Pesanan Masuk', 
                    data: <?= json_encode($chart_orders) ?>, 
                    backgroundColor: '#A855F7', 
                    borderRadius: 6,
                    barThickness: 30
                }] 
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } } }
        });

        // GRAFIK PRODUK DINAMIS
        <?php if(!empty($prod_data)): ?>
        new Chart(document.getElementById('chartProducts'), {
            type: 'doughnut',
            data: { 
                labels: <?= json_encode($prod_labels) ?>, 
                datasets: [{ 
                    data: <?= json_encode($prod_data) ?>, 
                    backgroundColor: <?= json_encode(array_slice($chart_colors, 0, count($prod_data))) ?>, 
                    borderWidth: 0,
                    hoverOffset: 4
                }] 
            },
            options: { cutout: '75%', plugins: { legend: { display: false } } }
        });
        <?php endif; ?>

        new Chart(document.getElementById('chartRevenue'), {
            type: 'line',
            data: { 
                labels: labels, 
                datasets: [{ 
                    label: 'Pendapatan (Rp)', 
                    data: <?= json_encode($chart_revenue) ?>, 
                    borderColor: '#10B981', 
                    backgroundColor: 'rgba(16, 185, 129, 0.1)', 
                    fill: true, 
                    tension: 0.4, 
                    borderWidth: 3,
                    pointRadius: 0,
                    pointHoverRadius: 6
                }] 
            },
            options: { 
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: function(c){ return 'Rp ' + c.raw.toLocaleString('id-ID'); } } } },
                scales: { y: { beginAtZero: true, ticks: { callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); } } }, x: { grid: { display: false } } } 
            }
        });
    </script>
</body>
</html>