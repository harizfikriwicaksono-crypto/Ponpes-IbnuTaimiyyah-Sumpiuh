<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) { header("Location: login_admin.php"); exit; }

$pesan = "";
// Proses Tambah Data
if (isset($_POST['submit'])) {
    $kategori = $_POST['kategori'];
    $nama = $_POST['nama'];
    
    // Proses Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $path = "uploads/fasilitas/" . time() . "_" . $gambar; // Rename file agar tidak bentrok
    
    if (move_uploaded_file($tmp_name, $path)) {
        $query = "INSERT INTO fasilitas (kategori, nama, gambar) VALUES ('$kategori', '$nama', '$path')";
        if (mysqli_query($koneksi, $query)) {
            $pesan = "<p style='color:green;'>Data fasilitas berhasil ditambahkan!</p>";
        } else {
            $pesan = "<p style='color:red;'>Gagal menyimpan ke database.</p>";
        }
    } else {
        $pesan = "<p style='color:red;'>Gagal mengunggah gambar.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Fasilitas</title>
    <style>
        body { font-family: sans-serif; background: #eef2f5; padding: 20px; }
        .box { background: #fff; padding: 20px; border-radius: 8px; max-width: 600px; margin: 0 auto 20px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;}
        button { background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; background: #fff; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    </style>
</head>
<body>
    <a href="dashboard_admin.php" style="display:inline-block; margin-bottom:20px; color:#333; text-decoration:none;">&larr; Kembali ke Dashboard</a>
    
    <div class="box">
        <h3>Tambah Fasilitas Baru</h3>
        <?= $pesan ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Kategori (Class CSS):</label>
            <select name="kategori" required>
                <option value="asrama">Asrama</option>
                <option value="kelas">Kelas</option>
                <option value="masjid">Masjid</option>
                <option value="lapangan">Lapangan</option>
                <option value="lab-komp">Lab Komputer</option>
                <option value="tempat-makan">Tempat Makan</option>
                <option value="perpus">Perpustakaan</option>
                <option value="uks">UKS</option>
            </select>
            
            <label>Nama Fasilitas:</label>
            <input type="text" name="nama" required placeholder="Contoh: Gedung Asrama Putra">
            
            <label>Upload Gambar:</label>
            <input type="file" name="gambar" accept="image/*" required>
            
            <button type="submit" name="submit">Simpan Fasilitas</button>
        </form>
    </div>

    <div class="box" style="max-width: 800px;">
        <h3>Daftar Fasilitas</h3>
        <table>
            <tr><th>No</th><th>Kategori</th><th>Nama</th><th>Gambar</th></tr>
            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM fasilitas ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($data)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><img src="<?= htmlspecialchars($row['gambar']) ?>" width="80"></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>