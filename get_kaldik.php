<?php
header('Content-Type: application/json');
require_once 'config/koneksi.php';

try {
    // Ambil semua data kalender, urutkan dari tahun ajaran terbaru
    $stmt = $pdo->query("SELECT tahun, gambar, deskripsi FROM kalender_akademik ORDER BY tahun DESC");
    $listKalender = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($listKalender);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>