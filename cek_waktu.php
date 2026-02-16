<?php
include 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Waktu Server</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg text-center max-w-md w-full">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Status Waktu Server (WITA)</h2>
        
        <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
            <p class="text-xs text-blue-500 font-bold uppercase mb-1">Waktu di Script (PHP)</p>
            <h3 class="text-3xl font-mono font-bold text-gray-800">
                <?= date('H:i:s') ?>
            </h3>
            <p class="text-sm text-gray-500"><?= date('d F Y') ?></p>
            <p class="text-xs text-green-600 mt-1 font-bold">Zona: <?= date_default_timezone_get() ?></p>
        </div>

        <div class="p-4 bg-orange-50 rounded-lg border border-orange-100">
            <p class="text-xs text-orange-500 font-bold uppercase mb-1">Waktu di Database (MySQL)</p>
            <?php
                $sql_time = $conn->query("SELECT NOW() as waktu_db")->fetch_assoc()['waktu_db'];
            ?>
            <h3 class="text-3xl font-mono font-bold text-gray-800">
                <?= date('H:i:s', strtotime($sql_time)) ?>
            </h3>
            <p class="text-sm text-gray-500"><?= date('d F Y', strtotime($sql_time)) ?></p>
        </div>

        <div class="mt-8 text-xs text-gray-400">
            *Pastikan kedua jam di atas sama dengan jam tangan/HP Anda sekarang.
        </div>
        
        <a href="index.php" class="block mt-6 text-blue-600 hover:underline font-bold text-sm">Kembali ke Website</a>
    </div>
</body>
</html>