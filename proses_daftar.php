<?php
require_once 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Tangkap Data Step 1 (Pribadi)
    $nama         = $_POST['nama'];
    $nik          = $_POST['nik'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tgl_lahir    = $_POST['tgl_lahir'];
    $alamat       = $_POST['alamat'];
    $gender       = $_POST['gender'];
    $hp           = $_POST['hp'];
    $email        = $_POST['email'];

    // 2. Tangkap Data Step 2 (Wali)
    $nama_ayah    = $_POST['nama_ayah'];
    $nama_ibu     = $_POST['nama_ibu'];
    $pekerjaan    = $_POST['pekerjaan'];
    $hp_wali      = $_POST['hp_wali'];

    // 3. Tangkap Data Step 3 & 4 (Pendidikan & Program)
    $asal_sekolah = $_POST['asal_sekolah'];
    $tahun_lulus  = (int)$_POST['tahun_lulus'];
    $nilai        = (float)$_POST['nilai'];
    $program      = $_POST['program'];
    $gelombang    = $_POST['gelombang'];
    
    // Penyakit opsional, jika kosong setel string kosong
    $penyakit     = isset($_POST['penyakit']) ? trim($_POST['penyakit']) : '-';

    // 4. Proses Multiple File Upload (file_ijazah[])
    $target_dir         = "uploads/pendaftaran/";
    $ekstensi_diizinkan = ['pdf', 'jpg', 'jpeg', 'png'];
    $file_tersimpan     = []; // Array untuk menyimpan nama file yang sukses diupload
    $upload_sukses      = true;

    // Buat folder jika belum ada
    if(!is_dir($target_dir)){
        mkdir($target_dir, 0777, true);
    }

    // Cek apakah ada file yang dikirim
    if (!empty($_FILES['file_ijazah']['name'][0])) {
        $jumlah_file = count($_FILES['file_ijazah']['name']);
        
        for ($i = 0; $i < $jumlah_file; $i++) {
            $nama_file   = $_FILES['file_ijazah']['name'][$i];
            $ukuran_file = $_FILES['file_ijazah']['size'][$i];
            $tmp_name    = $_FILES['file_ijazah']['tmp_name'][$i];
            $error_file  = $_FILES['file_ijazah']['error'][$i];
            
            $ekstensi_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

            // Validasi Error, Ekstensi, dan Ukuran (Maks 2MB per file)
            if ($error_file === 0 && in_array($ekstensi_file, $ekstensi_diizinkan) && $ukuran_file <= 2000000) {
                
                $nama_file_baru = uniqid('berkas_') . '_' . $i . '.' . $ekstensi_file;
                $target_file    = $target_dir . $nama_file_baru;

                if (move_uploaded_file($tmp_name, $target_file)) {
                    // Masukkan nama file ke array jika berhasil pindah
                    $file_tersimpan[] = $nama_file_baru;
                } else {
                    $upload_sukses = false;
                }
            } else {
                 $upload_sukses = false;
            }
        }
    } else {
        $upload_sukses = false;
    }

    // Jika gagal upload file apa pun, batalkan pendaftaran
    if (!$upload_sukses || empty($file_tersimpan)) {
        header("Location: daftar.php?status=gagal_upload");
        exit;
    }

    // Convert array nama file menjadi string JSON agar bisa disimpan di 1 kolom database
    $file_ijazah_json = json_encode($file_tersimpan);

    // 5. Simpan ke Database
    $query = "INSERT INTO tb_pendaftaran_santri 
              (nama, nik, tempat_lahir, tgl_lahir, alamat, gender, hp, email, nama_ayah, nama_ibu, pekerjaan, hp_wali, asal_sekolah, tahun_lulus, nilai, program, gelombang, penyakit, file_ijazah) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
              
    $stmt = mysqli_prepare($koneksi, $query);
    
    // Tipe data parameter: s (string), d (double/float), i (integer)
    // Perhatikan tambahan huruf 's' menjadi 19 karakter dan tambahan variabel $gelombang
    mysqli_stmt_bind_param($stmt, "sssssssssssssidssss", 
        $nama, $nik, $tempat_lahir, $tgl_lahir, $alamat, $gender, $hp, $email, 
        $nama_ayah, $nama_ibu, $pekerjaan, $hp_wali, 
        $asal_sekolah, $tahun_lulus, $nilai, 
        $program, $gelombang, $penyakit, $file_ijazah_json
    );

    if (mysqli_stmt_execute($stmt)) {
        // Jika sukses, lempar status ke URL agar dibaca oleh script.js dan memunculkan Popup Sukses
        header("Location: daftar.php?status=sukses");
    } else {
        header("Location: daftar.php?status=gagal_db");
    }
    
    mysqli_stmt_close($stmt);

} else {
    header("Location: daftar.php");
}
?>