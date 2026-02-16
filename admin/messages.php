<?php
// File: admin/messages.php
include 'auth.php'; // Pastikan admin sudah login
include '../config/database.php';

// --- LOGIKA HAPUS PESAN ---
if (isset($_GET['delete'])) {
    $id = $conn->real_escape_string($_GET['delete']);
    
    // Query Hapus
    $sql = "DELETE FROM messages WHERE id='$id'";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Pesan berhasil dihapus!');
                window.location='messages.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus pesan: " . $conn->error . "');
                window.location='messages.php';
              </script>";
    }
}

// Ambil Semua Pesan (Terbaru di atas)
$messages = $conn->query("SELECT * FROM messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Admin Dapur Trio Lala</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <?php include 'layout_sidebar.php'; ?>

    <main class="md:ml-64 p-4 md:p-8 min-h-screen transition-all duration-300">
        
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border-l-4 border-orange-500 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Kotak Masuk</h2>
                <p class="text-gray-500 text-sm mt-1">Pesan dari formulir "Hubungi Kami" di website.</p>
            </div>
            <div class="bg-orange-100 text-orange-700 px-4 py-2 rounded-lg font-bold text-sm">
                Total: <?= $messages->num_rows ?> Pesan
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
            <?php if ($messages->num_rows > 0): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white text-sm uppercase tracking-wider">
                                <th class="p-4 font-semibold w-16 text-center">No</th>
                                <th class="p-4 font-semibold w-40">Tanggal</th>
                                <th class="p-4 font-semibold w-48">Pengirim</th>
                                <th class="p-4 font-semibold">Isi Pesan</th>
                                <th class="p-4 font-semibold w-32 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php 
                            $no = 1;
                            while($msg = $messages->fetch_assoc()): 
                            ?>
                            <tr class="hover:bg-orange-50 transition duration-150 ease-in-out group">
                                <td class="p-4 text-center text-gray-500 font-medium">
                                    <?= $no++ ?>
                                </td>
                                <td class="p-4 text-sm text-gray-600 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <?= isset($msg['created_at']) ? date('d M Y H:i', strtotime($msg['created_at'])) : '-' ?>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <h4 class="font-bold text-gray-800 text-sm"><?= htmlspecialchars($msg['name']) ?></h4>
                                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', $msg['phone']) ?>" target="_blank" class="text-green-600 text-xs flex items-center gap-1 mt-1 hover:underline font-medium">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.516-.173-.009-.371-.009-.57-.009-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        <?= $msg['phone'] ?>
                                    </a>
                                </td>
                                <td class="p-4">
                                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100 text-gray-700 text-sm leading-relaxed italic relative">
                                        <span class="absolute top-2 left-2 text-gray-300 text-2xl font-serif">"</span>
                                        <span class="relative z-10 px-2"><?= nl2br(htmlspecialchars($msg['message'])) ?></span>
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex flex-col gap-2 items-center">
                                        <a href="https://wa.me/<?= preg_replace('/^0/', '62', $msg['phone']) ?>?text=Halo%20<?= urlencode($msg['name']) ?>%2C%20terima%20kasih%20telah%20menghubungi%20Dapur%20Trio%20Lala." target="_blank" class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-lg transition shadow-sm w-full text-xs font-bold flex justify-center items-center gap-1">
                                            <span>Balas WA</span>
                                        </a>
                                        
                                        <a href="messages.php?delete=<?= $msg['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pesan dari <?= htmlspecialchars($msg['name']) ?> ini? Data tidak dapat dikembalikan.')" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition shadow-sm w-full text-xs font-bold flex justify-center items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            <span>Hapus</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-12 text-center flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-gray-300 mb-4">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700">Belum ada pesan masuk</h3>
                    <p class="text-gray-500 mt-2">Pesan dari pelanggan akan muncul di sini.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

</body>
</html>