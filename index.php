<?php
// File: index.php
include 'config/database.php';

// 1. Rekam Pengunjung
$ip = $_SERVER['REMOTE_ADDR'];
$date = date('Y-m-d');
$check = $conn->query("SELECT id FROM visitors WHERE ip_address='$ip' AND access_date='$date'");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO visitors (ip_address, access_date) VALUES ('$ip', '$date')");
}

// 2. LOGIKA DATA
$products = $conn->query("SELECT * FROM products ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAPUR TRIO LALA - Aneka Kue & Nasi Kotak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
        
        .product-card:hover { transform: translateY(-5px); }
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: visible !important; }

        /* Custom Styles & Animations */
        .logo-glow { filter: drop-shadow(0 0 30px rgba(251, 191, 36, 0.5)); will-change: filter, transform; }
        
        @keyframes slow-pulse { 
            0%, 100% { transform: scale(1); opacity: 1; } 
            50% { transform: scale(1.02); opacity: 0.95; } 
        }
        
        @keyframes ken-burns {
            0% { transform: scale(1); }
            100% { transform: scale(1.15); }
        }

        .animate-slow-pulse { animation: slow-pulse 6s ease-in-out infinite; }
        .animate-ken-burns { animation: ken-burns 25s ease-out infinite alternate; }
        
        .text-gradient-gold { 
            background: linear-gradient(to right, #fbbf24, #d97706, #fbbf24); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
            background-size: 200% auto;
            animation: shine 5s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }
        
        /* Navbar Style */
        .glass-nav { 
            background: rgba(20, 20, 20, 0.7); 
            backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(255,255,255,0.05); 
        }

        /* CSS KHUSUS SLIDER TESTIMONI */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-orange-50/50 text-gray-800 antialiased selection:bg-orange-500 selection:text-white">

    <nav class="glass-nav p-4 fixed w-full top-0 z-50 transition-all duration-300">
        <div class="container mx-auto flex justify-between items-center">
            <a href="#" class="flex items-center gap-3 group">
                <div class="relative">
                    <div class="absolute inset-0 bg-orange-500 rounded-full blur opacity-20 group-hover:opacity-40 transition"></div>
                    <img src="https://dapurtriolala.elinktech.id/logotoko.png" alt="Logo Dapur Trio Lala" class="relative h-10 md:h-12 object-contain bg-white/90 rounded-full p-1 border border-white/20">
                </div>
                <span class="text-white font-bold tracking-widest text-sm hidden md:block uppercase font-sans">DAPUR TRIO LALA</span>
            </a>
            
            <div class="hidden md:flex space-x-10 items-center">
                <a href="#tentang" class="text-white/80 font-medium hover:text-white transition tracking-widest text-xs uppercase hover:underline decoration-orange-500 decoration-2 underline-offset-8">Tentang Kami</a>
                <a href="#produk" class="text-white/80 font-medium hover:text-white transition tracking-widest text-xs uppercase hover:underline decoration-orange-500 decoration-2 underline-offset-8">Menu</a>
                <a href="#testimoni" class="text-white/80 font-medium hover:text-white transition tracking-widest text-xs uppercase hover:underline decoration-orange-500 decoration-2 underline-offset-8">Ulasan</a>
                <a href="#kontak" class="text-white/80 font-medium hover:text-white transition tracking-widest text-xs uppercase hover:underline decoration-orange-500 decoration-2 underline-offset-8">Kontak</a>
            </div>
            <a href="#pesan" class="bg-white text-gray-900 px-6 py-2.5 rounded-full font-bold hover:bg-orange-500 hover:text-white transition shadow-[0_0_20px_rgba(255,255,255,0.3)] hover:shadow-orange-500/50 text-xs tracking-widest uppercase transform hover:-translate-y-0.5">PESAN SEKARANG</a>
        </div>
    </nav>

    <header class="relative h-screen flex items-center justify-center overflow-hidden bg-gray-900">
        <div class="absolute inset-0 z-0 animate-ken-burns bg-cover bg-center" style="background-image: url('https://dapurtriolala.elinktech.id/latar.png');"></div>
        <div class="absolute inset-0 bg-black/50 z-10"></div> 
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-black/60 z-10"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20 z-10 mix-blend-overlay"></div>

        <div class="relative z-40 text-center px-4 max-w-5xl mx-auto mt-10">
            <div class="relative inline-block mb-8 group">
                 <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-orange-500/20 blur-[100px] rounded-full -z-10 animate-pulse"></div>
                 <img src="https://dapurtriolala.elinktech.id/logotoko.png" alt="Logo Besar Berkilau" class="h-32 md:h-48 mx-auto logo-glow animate-slow-pulse object-contain drop-shadow-2xl">
            </div>

            <h2 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight leading-[1.1] drop-shadow-xl">
                Cita Rasa <span class="text-gradient-gold italic pr-2">Lezat</span>, <br>
                Kualitas <span class="italic font-serif font-light text-yellow-100">Terjamin.</span>
            </h2>
            <p class="text-gray-200 text-lg md:text-xl mb-12 max-w-2xl mx-auto font-light tracking-wide opacity-90 leading-relaxed font-sans">
                Solusi Nasi Kotak & Kue Basah Premium untuk segala acara Anda. <br class="hidden md:block">Fresh, Higienis, dan Menggugah Selera.
            </p>

            <div class="flex flex-col md:flex-row justify-center gap-5">
                <a href="#produk" class="group relative bg-orange-600 hover:bg-orange-500 text-white font-bold py-4 px-12 rounded-full shadow-2xl transition transform hover:scale-105 overflow-hidden ring-2 ring-orange-500 ring-offset-2 ring-offset-black/50">
                    <span class="relative tracking-widest text-sm uppercase z-10">Lihat Menu</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1s_infinite]"></div>
                </a>
                <a href="#testimoni" class="bg-white/5 backdrop-blur-md text-white hover:bg-white/10 font-bold py-4 px-12 rounded-full shadow-lg transition transform hover:scale-105 border border-white/20 tracking-widest text-sm uppercase flex items-center justify-center gap-3 group">
                    <span>Apa Kata Mereka?</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
        
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-30 animate-bounce text-white/50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </div>
    </header>

    <section id="tentang" class="py-24 bg-white relative z-20">
        <div class="container mx-auto px-4 text-center max-w-5xl">
            <span class="text-orange-600 font-bold tracking-[0.2em] text-xs uppercase mb-3 block">Premium Catering & Bakery</span>
            <h3 class="text-3xl md:text-5xl font-bold text-gray-900 mb-8">Tentang DAPUR TRIO LALA</h3>
            <div class="w-24 h-1 bg-orange-500 mx-auto mb-10"></div>
            
            <div class="text-gray-600 text-lg leading-relaxed mb-12 font-light px-4 space-y-6">
                <p>
                    Kami menyediakan aneka <strong class="text-orange-700">kue basah</strong> dan <strong class="text-orange-700">nasi kotak</strong> dengan cita rasa lezat, higienis, dan dibuat dari bahan berkualitas pilihan. Cocok untuk berbagai acara seperti arisan, rapat, pengajian, ulang tahun, syukuran, hingga kebutuhan konsumsi harian.
                </p>
                <div class="grid md:grid-cols-2 gap-8 text-left mt-12">
                    <div class="bg-orange-50 p-8 rounded-2xl shadow-sm hover:shadow-md transition border border-orange-100">
                        <div class="bg-orange-100 w-12 h-12 rounded-full flex items-center justify-center mb-4 text-2xl">🍰</div>
                        <h4 class="font-bold text-xl text-gray-900 mb-2 font-serif">Aneka Kue Basah</h4>
                        <p class="text-sm text-gray-600">Tersedia berbagai pilihan kue tradisional dan modern dengan rasa autentik dan tampilan menarik. Fresh dibuat setiap hari sehingga tetap lembut dan nikmat.</p>
                    </div>
                    <div class="bg-orange-50 p-8 rounded-2xl shadow-sm hover:shadow-md transition border border-orange-100">
                        <div class="bg-orange-100 w-12 h-12 rounded-full flex items-center justify-center mb-4 text-2xl">🍱</div>
                        <h4 class="font-bold text-xl text-gray-900 mb-2 font-serif">Aneka Nasi Kotak</h4>
                        <p class="text-sm text-gray-600">Menu lengkap dengan lauk variatif, porsi pas, rasa rumahan yang menggugah selera, dan kemasan rapi. Bisa request menu sesuai kebutuhan acara.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-4 mt-8">
                <span class="px-6 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-600 border border-gray-200">✅ Fresh & Higienis</span>
                <span class="px-6 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-600 border border-gray-200">✅ Bisa Custom Menu</span>
                <span class="px-6 py-2 bg-gray-100 rounded-full text-sm font-semibold text-gray-600 border border-gray-200">✅ Cocok Berbagai Acara</span>
            </div>
        </div>
    </section>

    <section id="produk" class="py-24 bg-orange-50/50 container mx-auto px-4 relative">
        <div class="text-center mb-16">
            <span class="text-orange-600 font-bold tracking-[0.2em] text-xs uppercase mb-2 block">Menu Spesial</span>
            <h3 class="text-3xl md:text-5xl font-bold text-gray-900 mb-4">Menu Pilihan Kami</h3>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto font-light">Silakan pilih paket nasi kotak atau aneka kue yang Anda inginkan.</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10 max-w-7xl mx-auto">
            <?php if($products->num_rows > 0): ?>
                <?php while($item = $products->fetch_assoc()): 
                    $p_name = $item['name'];
                    $rating_data = $conn->query("SELECT AVG(rating) as rate, COUNT(*) as total FROM reviews WHERE product_name = '$p_name'")->fetch_assoc();
                    $rating_val = round($rating_data['rate'] ?? 5, 1);
                    $rating_count = $rating_data['total'] ?? 0;
                ?>
                <div class="bg-white rounded-[2rem] shadow-xl hover:shadow-2xl overflow-hidden transition-all duration-500 product-card h-full flex flex-col relative group border border-gray-100">
                    <div class="h-72 overflow-hidden bg-gray-200 relative">
                         <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10"></div>
                        <img src="assets/img/<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 ease-in-out">
                         <div class="absolute bottom-4 right-4 bg-white/90 backdrop-blur text-gray-900 px-4 py-1.5 rounded-full shadow-lg text-sm font-bold z-20">
                            <?= formatRupiah($item['price']) ?>
                        </div>
                    </div>
                    
                    <div class="p-8 flex-1 flex flex-col justify-between relative">
                        <div class="mb-4">
                            <div class="flex items-center gap-1 mb-2">
                                <span class="text-orange-500 text-sm">★</span>
                                <span class="font-bold text-gray-700 text-sm"><?= $rating_val ?></span>
                                <span class="text-gray-400 text-xs ml-1">(<?= $rating_count ?> ulasan)</span>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-900 mb-3 font-serif group-hover:text-orange-600 transition"><?= $item['name'] ?></h4>
                            <p class="text-gray-500 text-sm line-clamp-2 leading-relaxed font-light"><?= $item['description'] ?></p>
                        </div>
                        <button onclick="addToOrder('<?= $item['code'] ?>', '<?= $item['name'] ?>', <?= $item['price'] ?>)" class="w-full py-4 rounded-xl border border-gray-900 text-gray-900 font-bold hover:bg-gray-900 hover:text-white transition uppercase text-xs tracking-widest">
                            + Tambah Keranjang
                        </button>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-20"><p class="text-gray-400 text-xl italic">Menu belum tersedia. Silakan hubungi Admin.</p></div>
            <?php endif; ?>
        </div>
    </section>

    <section id="testimoni" class="py-24 relative overflow-hidden bg-white">
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-12">
                 <span class="text-orange-600 font-bold tracking-widest text-xs uppercase mb-2 block">Testimonials</span>
                <h3 class="text-3xl md:text-5xl font-bold text-gray-900">Kata Mereka Tentang Kami</h3>
                <p class="text-orange-600/80 text-xs md:text-sm mt-4 font-bold animate-pulse flex items-center justify-center gap-2">
                    <span>👈</span> Geser ke samping untuk melihat lainnya <span>👉</span>
                </p>
            </div>

            <div class="relative group max-w-7xl mx-auto">
                <button onclick="scrollSlider(-1)" class="absolute left-0 top-1/2 -translate-y-1/2 z-20 bg-white hover:bg-orange-600 hover:text-white text-gray-800 p-4 rounded-full shadow-2xl transition-all duration-300 focus:outline-none transform hover:scale-110 -ml-5 md:-ml-8 border border-gray-100 hidden md:block">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>

                <div id="testimonialSlider" class="flex overflow-x-auto gap-4 md:gap-6 pb-10 hide-scrollbar snap-x snap-mandatory px-4 md:px-0 scroll-smooth">
                    <?php 
                    $latest_reviews = $conn->query("SELECT * FROM reviews WHERE rating >= 4 ORDER BY created_at DESC");
                    if($latest_reviews->num_rows > 0):
                        while($rev = $latest_reviews->fetch_assoc()):
                    ?>
                    <div class="flex-none w-72 md:w-96 bg-gray-50 p-6 md:p-10 rounded-[2rem] relative group hover:bg-orange-600 hover:text-white transition duration-500 snap-center cursor-pointer border border-gray-100">
                        <div class="text-orange-400 group-hover:text-yellow-300 text-lg mb-4 md:mb-6 flex gap-1">
                            <?= str_repeat('★', $rev['rating']) ?>
                        </div>
                        <div class="mb-6 md:mb-8">
                            <p class="text-gray-600 group-hover:text-orange-50 text-sm md:text-lg italic leading-relaxed font-serif">"<?= $rev['comment'] ?>"</p>
                        </div>
                        <div class="flex items-center gap-4 border-t border-gray-200 group-hover:border-white/20 pt-4 md:pt-6 mt-auto">
                            <div class="w-10 h-10 md:w-12 md:h-12 bg-white text-orange-600 rounded-full flex items-center justify-center font-bold text-lg md:text-xl shadow-md shrink-0">
                                <?= substr($rev['customer_name'], 0, 1) ?>
                            </div>
                            <div>
                                 <h5 class="font-bold text-gray-900 group-hover:text-white text-sm md:text-base truncate w-36 md:w-40"><?= $rev['customer_name'] ?></h5>
                                 <p class="text-gray-400 group-hover:text-orange-200 text-xs font-bold uppercase tracking-wide truncate w-36 md:w-40"><?= $rev['product_name'] ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; else: ?>
                    <div class="w-full text-center text-gray-400 py-10">Belum ada ulasan yang ditampilkan.</div>
                    <?php endif; ?>
                </div>

                <button onclick="scrollSlider(1)" class="absolute right-0 top-1/2 -translate-y-1/2 z-20 bg-white hover:bg-orange-600 hover:text-white text-gray-800 p-4 rounded-full shadow-2xl transition-all duration-300 focus:outline-none transform hover:scale-110 -mr-5 md:-mr-8 border border-gray-100 hidden md:block">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
            
            <div class="text-center mt-8">
                <button onclick="toggleModal('modalReview')" class="text-gray-500 hover:text-orange-600 font-medium text-sm border-b border-gray-300 hover:border-orange-600 transition pb-1">
                    Bagikan Pengalamanmu
                </button>
            </div>
        </div>
    </section>

    <section id="pesan" class="py-24 bg-gray-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-600 rounded-full blur-[200px] opacity-20"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto bg-white rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row">
                <div class="bg-orange-600 p-10 md:w-1/3 text-white flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/30"></div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold font-serif mb-2">Formulir Pesanan</h3>
                        <p class="text-orange-100 text-sm mb-8">Lengkapi data di bawah, kami akan kirimkan invoice via WhatsApp.</p>
                        
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">1</div>
                                <span class="text-sm font-medium">Pilih Menu</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">2</div>
                                <span class="text-sm font-medium">Isi Data</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">3</div>
                                <span class="text-sm font-medium">Bayar & Selesai</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 mt-10">
                         <p class="text-xs text-orange-200">Pembayaran via:</p>
                         <p class="font-bold">BCA - Enda nur ajibah</p>
                    </div>
                </div>

                <div class="p-10 md:w-2/3 bg-white">
                    <form action="order_process.php" method="POST">
                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="text-gray-700 font-bold text-xs uppercase tracking-wide">Nama Lengkap</label>
                                <input type="text" name="nama" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-500 focus:bg-white transition text-gray-900">
                            </div>
                            <div class="space-y-2">
                                <label class="text-gray-700 font-bold text-xs uppercase tracking-wide">WhatsApp</label>
                                <input type="number" name="whatsapp" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-500 focus:bg-white transition text-gray-900" placeholder="08...">
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="text-gray-700 font-bold text-xs uppercase tracking-wide">Tanggal Pengiriman</label>
                                <input type="date" name="tanggal_kirim" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-500 focus:bg-white transition text-gray-900">
                            </div>
                            <div class="space-y-2">
                                <label class="text-gray-700 font-bold text-xs uppercase tracking-wide">Jam Pengiriman</label>
                                <input type="time" name="jam_kirim" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-500 focus:bg-white transition text-gray-900">
                            </div>
                        </div>
                        
                        <div class="mb-6 space-y-2">
                            <label class="text-gray-700 font-bold text-xs uppercase tracking-wide">Alamat Pengiriman</label>
                            <textarea name="alamat" rows="2" required class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-500 focus:bg-white transition resize-none text-gray-900"></textarea>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-5 mb-6 border border-gray-100 max-h-60 overflow-y-auto custom-scroll">
                            <h4 class="text-gray-900 font-bold mb-4 text-xs uppercase flex items-center gap-2">
                                <span>🛒</span> Detail Menu
                            </h4>
                            <?php 
                            if($products->num_rows > 0) {
                                $products->data_seek(0);
                                while($p = $products->fetch_assoc()): 
                            ?>
                            <div class="flex justify-between items-center mb-3 pb-3 border-b border-gray-200 last:border-0 last:mb-0 last:pb-0">
                                <div>
                                    <span class="font-bold text-gray-800 text-sm block"><?= $p['name'] ?></span>
                                    <span class="text-xs text-orange-600 font-bold"><?= formatRupiah($p['price']) ?></span>
                                </div>
                                <div class="flex items-center bg-white rounded border border-gray-300">
                                    <button type="button" onclick="updateQty('<?= $p['code'] ?>', -1, <?= $p['price'] ?>)" class="w-8 h-8 hover:bg-gray-100 text-gray-500 font-bold">-</button>
                                    <input type="number" id="qty_<?= $p['code'] ?>" name="qty[<?= $p['code'] ?>]" value="0" readonly class="w-10 text-center border-none focus:ring-0 font-bold text-gray-900 text-sm bg-transparent p-0">
                                    <button type="button" onclick="updateQty('<?= $p['code'] ?>', 1, <?= $p['price'] ?>)" class="w-8 h-8 hover:bg-gray-100 text-green-600 font-bold">+</button>
                                </div>
                            </div>
                            <?php endwhile; } ?>
                        </div>

                        <div class="flex justify-between items-end mb-6">
                            <span class="text-sm font-bold text-gray-500 uppercase">Total Estimasi:</span>
                            <div class="text-right">
                                <span id="total_display" class="text-3xl font-bold text-gray-900">Rp 0</span>
                                <input type="hidden" name="total_harga" id="total_input" value="0">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-black transition shadow-xl text-sm tracking-widest uppercase flex justify-center items-center gap-2">
                            Buat Pesanan
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-20 bg-black text-white relative border-t border-gray-900">
        <div class="container mx-auto px-4 flex flex-col md:flex-row gap-16 justify-between items-center">
            <div class="md:w-1/2">
                <h3 class="text-4xl font-bold font-serif mb-6">Ada Pertanyaan? <br> Hubungi Kami.</h3>
                <p class="text-gray-400 mb-8 text-lg font-light">Kami siap melayani pesanan arisan, rapat, atau acara spesial Anda bersama DAPUR TRIO LALA.</p>
                <div class="space-y-6">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-full bg-gray-900 flex items-center justify-center text-orange-500 border border-gray-800">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-widest">WhatsApp</p>
                            <p class="font-bold text-xl">0881-0375-78447</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-full bg-gray-900 flex items-center justify-center text-orange-500 border border-gray-800">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-widest">Lokasi</p>
                            <p class="font-bold text-xl">Denpasar, Bali</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="md:w-1/2 w-full">
                <form action="process_message.php" method="POST" class="bg-gray-900 p-8 rounded-2xl border border-gray-800">
                    <div class="space-y-4">
                        <input type="text" name="name" required class="w-full bg-black border border-gray-800 p-4 rounded-xl text-white focus:border-orange-600 focus:outline-none transition" placeholder="Nama Anda">
                        <input type="number" name="whatsapp" required class="w-full bg-black border border-gray-800 p-4 rounded-xl text-white focus:border-orange-600 focus:outline-none transition" placeholder="Nomor WhatsApp">
                        <textarea name="message" rows="3" required class="w-full bg-black border border-gray-800 p-4 rounded-xl text-white focus:border-orange-600 focus:outline-none transition" placeholder="Tulis pesan..."></textarea>
                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 rounded-xl transition">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center mt-20 text-gray-600 text-xs tracking-widest">
            &copy; 2026 DAPUR TRIO LALA. All Rights Reserved.
        </div>
    </section>

    <div id="modalReview" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50 px-4">
        <div class="modal-overlay absolute w-full h-full bg-black/90 backdrop-blur-sm" onclick="toggleModal('modalReview')"></div>
        <div class="modal-container bg-white w-full md:max-w-md mx-auto rounded-3xl shadow-2xl z-50 overflow-y-auto transform transition-all scale-95 p-8 relative">
            <div class="absolute top-4 right-4 cursor-pointer text-gray-400 hover:text-gray-900 transition" onclick="toggleModal('modalReview')">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 text-center mb-6 font-serif">Berikan Ulasan</h3>
            <form action="submit_review.php" method="POST" class="space-y-4">
                <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-500" placeholder="Nama Anda">
                <select name="product_code" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white">
                    <?php 
                    if($products->num_rows > 0) {
                        $products->data_seek(0);
                        while($p = $products->fetch_assoc()): 
                    ?>
                        <option value="<?= $p['code'] ?>"><?= $p['name'] ?></option>
                    <?php endwhile; } ?>
                </select>
                <select name="rating" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-orange-500 font-bold bg-white">
                    <option value="5">★★★★★ (Sempurna)</option>
                    <option value="4">★★★★ (Puas)</option>
                    <option value="3">★★★ (Cukup)</option>
                </select>
                <textarea name="comment" required rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-orange-500" placeholder="Komentar Anda..."></textarea>
                <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-lg hover:bg-black transition">Kirim Ulasan</button>
            </form>
        </div>
    </div>

    <script>
        // Smooth Scroll & Logic
        let total = 0;
        function updateQty(code, change, price) {
            let input = document.getElementById('qty_' + code);
            if(!input) return; 
            let val = parseInt(input.value);
            let newVal = val + change;
            if (newVal < 0) newVal = 0;
            total += (newVal - val) * price;
            input.value = newVal;
            document.getElementById('total_display').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('total_input').value = total;
            
            // Highlight row if added
            if(change > 0) {
                input.parentElement.parentElement.classList.add('bg-orange-50');
                setTimeout(() => input.parentElement.parentElement.classList.remove('bg-orange-50'), 500);
            }
        }

        function addToOrder(code, name, price) {
            updateQty(code, 1, price);
            const pesanSection = document.getElementById('pesan');
            pesanSection.scrollIntoView({behavior: 'smooth', block: 'start'});
        }

        function toggleModal(modalID){
            const modal = document.getElementById(modalID);
            const container = modal.querySelector('.modal-container');
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
            if (!modal.classList.contains('opacity-0')) {
                setTimeout(() => { container.classList.remove('scale-95'); container.classList.add('scale-100'); }, 10);
            } else {
                 container.classList.remove('scale-100'); container.classList.add('scale-95');
            }
        }

        function scrollSlider(direction) {
            const slider = document.getElementById('testimonialSlider');
            slider.scrollBy({ left: direction * 400, behavior: 'smooth' });
        }
    </script>
</body>
</html>