<?php
// File: process_message.php
include 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tangkap data dari form
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['whatsapp']); 
    $message = $conn->real_escape_string($_POST['message']);

    // Simpan ke Database (Untuk Admin Panel)
    $sql = "INSERT INTO messages (name, phone, message) VALUES ('$name', '$phone', '$message')";

    if ($conn->query($sql) === TRUE) {
        
        // --- LOGIKA KIRIM KE WHATSAPP ADMIN BARU ---
        $no_admin = "62881037578447"; 
        
        $wa_text  = "Halo Admin DAPUR TRIO LALA, ada pesan baru dari website:\n\n";
        $wa_text .= "👤 Nama: $name\n";
        $wa_text .= "📱 No. WA: $phone\n";
        $wa_text .= "✉️ Isi Pesan: \"$message\"";

        // Encode pesan agar URL valid
        $url = "https://wa.me/$no_admin?text=" . urlencode($wa_text);

        // Redirect langsung ke WhatsApp
        header("Location: $url");
        exit;
        
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: index.php");
}
?>