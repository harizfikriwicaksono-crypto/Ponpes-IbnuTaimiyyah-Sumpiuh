<?php
session_start();
include 'config/koneksi.php';
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login_admin.php"); exit; }

$pesan = "";
if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $lulusan = mysqli_real_escape_string($koneksi, $_POST['lulusan']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $path = "uploads/pengajar/" . time() . "_" . $gambar;
    
    if (move_uploaded_file($tmp_name, $path)) {
        $query = "INSERT INTO pengajar (nama, jabatan, lulusan, deskripsi, gambar) VALUES ('$nama', '$jabatan', '$lulusan', '$deskripsi', '$path')";
        if (mysqli_query($koneksi, $query)) { $pesan = "<p style='color:green;'>Pengajar berhasil ditambahkan!</p>"; }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Pengajar</title>
    <style>
        body { font-family: sans-serif; background: #eef2f5; padding: 20px; }
        .box { background: #fff; padding: 20px; border-radius: 8px; max-width: 600px; margin: 0 auto 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #6f42c1; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <a href="dashboard_admin.php" style="display:inline-block; margin-bottom:20px; color:#333; text-decoration:none;">&larr; Kembali ke Dashboard</a>
    
    <div class="box">
        <h3>Tambah Pengajar Baru</h3>
        <?= $pesan ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="nama" required placeholder="Nama Lengkap & Gelar (Cth: Ust. Fulan, Lc.)">
            <input type="text" name="jabatan" required placeholder="Jabatan (Cth: Mudir 'Am)">
            <input type="text" name="lulusan" required placeholder="Lulusan (Cth: Lulusan LIPIA Jakarta)">
            <textarea name="deskripsi" rows="4" required placeholder="Deskripsi untuk Profil Modal..."></textarea>
            <label>Foto Profil:</label>
            <input type="file" name="gambar" accept="image/*" required>
            <button type="submit" name="submit">Simpan Pengajar</button>
        </form>
    </div>
</body>
</html>