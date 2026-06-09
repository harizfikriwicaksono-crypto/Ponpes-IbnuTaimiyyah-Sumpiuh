<?php
session_start();
include 'config/koneksi.php';
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login_admin.php"); exit; }

$pesan = "";
if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $info_angkatan = mysqli_real_escape_string($koneksi, $_POST['info_angkatan']);
    $pesan_testi = mysqli_real_escape_string($koneksi, $_POST['pesan']);
    
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $path = "uploads/alumni/" . time() . "_" . $gambar;
    
    if (move_uploaded_file($tmp_name, $path)) {
        $query = "INSERT INTO testimoni (nama, info_angkatan, pesan, gambar) VALUES ('$nama', '$info_angkatan', '$pesan_testi', '$path')";
        if (mysqli_query($koneksi, $query)) { $pesan = "<p style='color:green;'>Testimoni berhasil ditambahkan!</p>"; }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Testimoni</title>
    <style>
        body { font-family: sans-serif; background: #eef2f5; padding: 20px; }
        .box { background: #fff; padding: 20px; border-radius: 8px; max-width: 600px; margin: 0 auto 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;}
        button { background: #fd7e14; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <a href="dashboard_admin.php" style="display:inline-block; margin-bottom:20px; color:#333; text-decoration:none;">&larr; Kembali ke Dashboard</a>
    
    <div class="box">
        <h3>Tambah Testimoni Alumni</h3>
        <?= $pesan ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="nama" required placeholder="Nama Alumni">
            <input type="text" name="info_angkatan" required placeholder="Info (Cth: Alumni 2018 - Mahasiswa LIPIA)">
            <textarea name="pesan" rows="4" required placeholder="Isi pesan/testimoni alumni..."></textarea>
            <label>Foto Alumni:</label>
            <input type="file" name="gambar" accept="image/*" required>
            <button type="submit" name="submit">Simpan Testimoni</button>
        </form>
    </div>
</body>
</html>