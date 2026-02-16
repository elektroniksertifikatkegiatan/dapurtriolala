<?php
// File: admin/products.php
include 'auth.php';
include '../config/database.php';

// --- LOGIKA TAMBAH PRODUK ---
if (isset($_POST['add_product'])) {
    $code = $conn->real_escape_string($_POST['code']);
    $name = $conn->real_escape_string($_POST['name']);
    $price = $_POST['price'];         // Harga Jual
    $capital = $_POST['capital_price']; // Harga Modal
    $desc = $conn->real_escape_string($_POST['description']);
    
    // Upload Gambar
    $target_dir = "../assets/img/";
    $img_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $img_name;
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Query Insert
        $sql = "INSERT INTO products (code, name, price, capital_price, description, image) VALUES ('$code', '$name', '$price', '$capital', '$desc', '$img_name')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Produk berhasil ditambahkan ke Database!'); window.location='products.php';</script>";
        } else {
            echo "<script>alert('Error Database: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Gagal upload gambar.');</script>";
    }
}

// --- LOGIKA HAPUS PRODUK (UPDATE: LEBIH AMAN & BERSIH) ---
if (isset($_GET['delete'])) {
    $id = $conn->real_escape_string($_GET['delete']);
    
    // 1. Ambil nama file gambar dulu sebelum data dihapus
    $query_cek = $conn->query("SELECT image FROM products WHERE id='$id'");
    
    if ($query_cek->num_rows > 0) {
        $data = $query_cek->fetch_assoc();
        $file_path = "../assets/img/" . $data['image'];
        
        // 2. Hapus File Gambar dari Folder (Agar tidak jadi sampah di hosting)
        if (file_exists($file_path) && !empty($data['image'])) {
            unlink($file_path);
        }
        
        // 3. Hapus Data dari Database (Permanen)
        $sql_delete = "DELETE FROM products WHERE id='$id'";
        if ($conn->query($sql_delete) === TRUE) {
            echo "<script>alert('Produk BERHASIL DIHAPUS permanen dari Database & Folder!'); window.location='products.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data database: " . $conn->error . "'); window.location='products.php';</script>";
        }
    } else {
        echo "<script>alert('Produk tidak ditemukan!'); window.location='products.php';</script>";
    }
}

// --- LOGIKA EDIT PRODUK ---
if (isset($_POST['edit_product'])) {
    $id = $_POST['id'];
    $code = $conn->real_escape_string($_POST['code']);
    $name = $conn->real_escape_string($_POST['name']);
    $price = $_POST['price'];
    $capital = $_POST['capital_price'];
    $desc = $conn->real_escape_string($_POST['description']);
    
    // Cek jika ada gambar baru
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../assets/img/";
        $img_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $img_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Hapus gambar lama
            $old = $conn->query("SELECT image FROM products WHERE id='$id'")->fetch_assoc();
            if(file_exists("../assets/img/" . $old['image'])) unlink("../assets/img/" . $old['image']);
            
            $sql = "UPDATE products SET code='$code', name='$name', price='$price', capital_price='$capital', description='$desc', image='$img_name' WHERE id='$id'";
        }
    } else {
        $sql = "UPDATE products SET code='$code', name='$name', price='$price', capital_price='$capital', description='$desc' WHERE id='$id'";
    }
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Produk diperbarui!'); window.location='products.php';</script>";
    } else {
        echo "<script>alert('Error update: " . $conn->error . "');</script>";
    }
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - Admin Dapur Trio Lala</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-800">

    <?php include 'layout_sidebar.php'; ?>

    <main class="md:ml-64 p-8 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Daftar Menu</h2>
                <p class="text-gray-500 text-sm">Kelola produk yang tampil di website.</p>
            </div>
            <button onclick="toggleModal('modalAdd')" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition flex items-center gap-2">
                <span>+ Tambah Menu</span>
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="p-4 font-semibold">Foto</th>
                            <th class="p-4 font-semibold">Kode</th>
                            <th class="p-4 font-semibold">Nama Produk</th>
                            <th class="p-4 font-semibold text-right">Modal</th>
                            <th class="p-4 font-semibold text-right">Jual</th>
                            <th class="p-4 font-semibold text-right">Untung</th>
                            <th class="p-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while($row = $products->fetch_assoc()): 
                            $margin = $row['price'] - $row['capital_price'];
                        ?>
                        <tr class="hover:bg-orange-50 transition">
                            <td class="p-4">
                                <img src="../assets/img/<?= $row['image'] ?>" class="w-16 h-16 object-cover rounded-lg shadow-sm border border-gray-200" onerror="this.src='https://via.placeholder.com/64?text=No+Img'">
                            </td>
                            <td class="p-4 font-mono text-sm text-gray-500"><?= $row['code'] ?></td>
                            <td class="p-4 font-bold text-gray-800"><?= $row['name'] ?></td>
                            
                            <td class="p-4 text-right text-gray-500">
                                Rp <?= number_format($row['capital_price'],0,',','.') ?>
                            </td>
                            <td class="p-4 text-right font-bold text-orange-600">
                                Rp <?= number_format($row['price'],0,',','.') ?>
                            </td>
                            <td class="p-4 text-right font-bold text-green-600 text-sm">
                                +Rp <?= number_format($margin,0,',','.') ?>
                            </td>

                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button onclick="editProduct(<?= htmlspecialchars(json_encode($row)) ?>)" class="bg-blue-100 text-blue-600 hover:bg-blue-600 hover:text-white p-2 rounded-lg transition" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    
                                    <a href="products.php?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus <?= $row['name'] ?>? Data akan hilang PERMANEN dari database.')" class="bg-red-100 text-red-600 hover:bg-red-600 hover:text-white p-2 rounded-lg transition" title="Hapus Permanen">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="modalAdd" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="toggleModal('modalAdd')"></div>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="" method="POST" enctype="multipart/form-data" class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Tambah Menu Baru</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kode Produk (Unik)</label>
                            <input type="text" name="code" required class="w-full border border-gray-300 rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Contoh: KUE-SUS-01">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nama Produk</label>
                            <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Contoh: Kue Sus Fla Vanilla">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Harga Modal (HPP)</label>
                                <input type="number" name="capital_price" required class="w-full border border-gray-300 rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500" placeholder="3000">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Harga Jual</label>
                                <input type="number" name="price" required class="w-full border border-gray-300 rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500" placeholder="5000">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Jelaskan detail produk..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Foto Produk</label>
                            <input type="file" name="image" required class="w-full text-sm text-gray-500">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('modalAdd')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</button>
                        <button type="submit" name="add_product" class="px-4 py-2 bg-orange-600 text-white font-bold rounded-lg hover:bg-orange-700">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modalEdit" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="toggleModal('modalEdit')"></div>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form action="" method="POST" enctype="multipart/form-data" class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Edit Menu</h3>
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Kode Produk</label>
                            <input type="text" name="code" id="edit_code" required class="w-full border border-gray-300 rounded-lg p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nama Produk</label>
                            <input type="text" name="name" id="edit_name" required class="w-full border border-gray-300 rounded-lg p-2">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Harga Modal</label>
                                <input type="number" name="capital_price" id="edit_capital" required class="w-full border border-gray-300 rounded-lg p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Harga Jual</label>
                                <input type="number" name="price" id="edit_price" required class="w-full border border-gray-300 rounded-lg p-2">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" id="edit_desc" rows="3" class="w-full border border-gray-300 rounded-lg p-2"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Ganti Foto (Opsional)</label>
                            <input type="file" name="image" class="w-full text-sm text-gray-500">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('modalEdit')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</button>
                        <button type="submit" name="edit_product" class="px-4 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700">Update Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(modalID){
            document.getElementById(modalID).classList.toggle('hidden');
        }

        function editProduct(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_code').value = data.code;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_price').value = data.price;
            document.getElementById('edit_capital').value = data.capital_price; 
            document.getElementById('edit_desc').value = data.description;
            
            toggleModal('modalEdit');
        }
    </script>
</body>
</html>