<?php
header('Content-Type: application/json');
require_once 'config/koneksi.php';

try {
    $stmt = $pdo->query("SELECT * FROM data_biaya ORDER BY id ASC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $dataBiaya = [];

    foreach ($rows as $row) {
        $prog = $row['program'];
        $kat = $row['kategori'];
        $item = [
            "item" => $row['nama_biaya'],
            "harga" => (int)$row['nominal']
        ];

        if ($kat === 'umum') {
            // Untuk LPBA dan Tarbiyyatunnisa (Array Tunggal)
            if (!isset($dataBiaya[$prog])) {
                $dataBiaya[$prog] = [];
            }
            $dataBiaya[$prog][] = $item;
        } else {
            // Untuk Program yang dibagi 2 (Laju/Asrama, Putra/Putri)
            if (!isset($dataBiaya[$prog])) {
                $dataBiaya[$prog] = [];
            }
            if (!isset($dataBiaya[$prog][$kat])) {
                $dataBiaya[$prog][$kat] = [];
            }
            $dataBiaya[$prog][$kat][] = $item;
        }
    }

    echo json_encode($dataBiaya);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>