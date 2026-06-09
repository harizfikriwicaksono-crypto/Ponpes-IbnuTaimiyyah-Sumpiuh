<?php
// Set header agar output dibaca sebagai JSON
header('Content-Type: application/json');

// Panggil file koneksi Anda
require_once 'config/koneksi.php'; 

try {
    // Menggunakan variabel $pdo yang sudah Anda definisikan di koneksi.php
    $query = "SELECT judul, deskripsi, gambar, tag FROM program_donasi WHERE status = 'aktif' ORDER BY id DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    // Ambil semua data sebagai array asosiatif
    $donasiData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Tampilkan data dalam format JSON
    echo json_encode($donasiData);

} catch (PDOException $e) {
    // Jika terjadi error, kembalikan response error dalam format JSON juga
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "pesan" => "Gagal mengambil data donasi: " . $e->getMessage()
    ]);
}
?>