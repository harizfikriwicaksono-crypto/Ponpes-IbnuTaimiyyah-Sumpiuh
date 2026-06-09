<?php
header('Content-Type: application/json');
require_once 'config/koneksi.php';

try {
    // Ambil data dan urutkan berdasarkan program dan id
    $query = "SELECT program, kelas, jumlah FROM data_santri ORDER BY program, id ASC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format ulang data agar sesuai dengan struktur array JavaScript asli
    $dataSantri = [];
    foreach ($rows as $row) {
        $program = $row['program'];
        if (!isset($dataSantri[$program])) {
            $dataSantri[$program] = [];
        }
        $dataSantri[$program][] = [
            "kelas" => $row['kelas'],
            "jumlah" => (int)$row['jumlah']
        ];
    }

    echo json_encode($dataSantri);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>