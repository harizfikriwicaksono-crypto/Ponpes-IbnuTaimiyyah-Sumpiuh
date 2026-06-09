<?php
require_once 'config/koneksi.php';

// Pastikan file ini diakses melalui metode POST (submit form)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Tangkap dan bersihkan data dari form untuk keamanan
    $nama     = htmlspecialchars($_POST['nama']);
    $whatsapp = htmlspecialchars($_POST['whatsapp']);
    $program  = htmlspecialchars($_POST['program']);
    $nominal  = filter_var($_POST['nominal'], FILTER_SANITIZE_NUMBER_INT);

    try {
        // 2. Simpan data ke database menggunakan variabel $pdo Anda
        $query = "INSERT INTO data_donatur (nama_lengkap, no_whatsapp, program_pilihan, nominal) 
                  VALUES (:nama, :whatsapp, :program, :nominal)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':nama'     => $nama,
            ':whatsapp' => $whatsapp,
            ':program'  => $program,
            ':nominal'  => $nominal
        ]);

        // 3. Persiapkan format angka nominal (misal: 100000 jadi 100.000)
        $nominal_format = number_format($nominal, 0, ',', '.');

        // 4. Nomor WhatsApp Admin (Ganti dengan nomor bendahara ponpes, gunakan 62 di awal)
        $nomorWA_admin = "6285975099818"; 

        // 5. Buat pesan otomatis untuk WhatsApp
        $pesan = "Bismillah, Assalamu'alaikum Admin Ponpes Ibnu Taimiyyah.\n\n"
               . "Saya *$nama*, berniat ikut berpartisipasi dalam program donasi: *$program*.\n\n"
               . "Rencana Nominal: *Rp $nominal_format*\n\n"
               . "Mohon informasi nomor rekening atau panduan transfer selanjutnya. Syukron.";

        // 6. Redirect donatur ke WhatsApp
        $urlWA = "https://wa.me/" . $nomorWA_admin . "?text=" . rawurlencode($pesan);
        header("Location: " . $urlWA);
        exit;

    } catch (PDOException $e) {
        // Jika ada masalah database
        die("Terjadi kesalahan sistem pendataan: " . $e->getMessage());
    }
} else {
    // Jika ada yang mencoba mengakses file ini langsung dari URL
    header("Location: donasi.php");
    exit;
}
?>