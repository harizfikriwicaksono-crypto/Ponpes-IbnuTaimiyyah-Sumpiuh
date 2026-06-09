<?php
// Panggil koneksi database
require_once 'config/koneksi.php';

// Cek method POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Tangkap data
    $nama_lengkap        = $_POST['nama_lengkap'];
    $posisi_dilamar      = $_POST['posisi_dilamar'];
    $pendidikan_terakhir = $_POST['pendidikan_terakhir'];
    $no_hp               = $_POST['no_hp'];
    $email               = $_POST['email'];
    $alamat              = $_POST['alamat'];

    // Konfigurasi File
    $nama_file   = $_FILES['berkas_lamaran']['name'];
    $ukuran_file = $_FILES['berkas_lamaran']['size'];
    $error_file  = $_FILES['berkas_lamaran']['error'];
    $tmp_name    = $_FILES['berkas_lamaran']['tmp_name'];
    
    $target_dir  = "uploads/lamaran/";
    
    // Validasi file (Sekarang mengizinkan PDF, ZIP, RAR, JPG, JPEG, PNG)
    $ekstensi_diizinkan = ['pdf', 'zip', 'rar', 'jpg', 'jpeg', 'png'];
    $ekstensi_file      = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

    // Cek apakah ada file yang diupload
    if ($error_file === 4) {
        header("Location: rekrut.php?status=gagal");
        exit;
    }

    // Cek apakah ekstensi valid
    if (!in_array($ekstensi_file, $ekstensi_diizinkan)) {
        header("Location: rekrut.php?status=gagal");
        exit;
    }

    // Maks 2MB
    if ($ukuran_file > 2000000) {
        header("Location: rekrut.php?status=gagal");
        exit;
    }

    // Generate nama file unik
    $nama_file_baru = uniqid('lamaran_') . '.' . $ekstensi_file;
    $target_file    = $target_dir . $nama_file_baru;

    // Pastikan folder tersedia, jika tidak buat otomatis
    if(!is_dir($target_dir)){
        mkdir($target_dir, 0777, true);
    }

    // Proses Pindah file (Upload)
    if (move_uploaded_file($tmp_name, $target_file)) {
        
        // Simpan ke database (Prepared Statement)
        $query = "INSERT INTO tb_rekrutmen 
                  (nama_lengkap, posisi_dilamar, pendidikan_terakhir, alamat, no_hp, email, berkas_lamaran) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
                  
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sssssss", 
            $nama_lengkap, $posisi_dilamar, $pendidikan_terakhir, 
            $alamat, $no_hp, $email, $nama_file_baru
        );

        if (mysqli_stmt_execute($stmt)) {
            // Berhasil, kembalikan ke form rekrut dengan notifikasi sukses
            header("Location: rekrut.php?status=sukses");
        } else {
            // Gagal eksekusi database
            header("Location: rekrut.php?status=gagal");
        }
        mysqli_stmt_close($stmt);

    } else {
        // Gagal upload file ke folder
        header("Location: rekrut.php?status=gagal");
    }
} else {
    // Jika diakses langsung
    header("Location: rekrut.php");
}
?>