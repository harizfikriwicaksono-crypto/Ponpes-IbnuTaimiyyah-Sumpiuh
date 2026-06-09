<?php
session_start();

// 1. Cek Autentikasi Admin (Persis seperti di dashboard_admin.php)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit;
}

require_once 'config/koneksi.php'; // Panggil database PDO
include 'components/header.php';

// ==========================================
// LOGIKAPEMROSESAN DATA (CRUD)
// ==========================================

// A. TAMBAH PROGRAM BARU (CREATE)
if (isset($_POST['tambah_program'])) {
    $judul     = htmlspecialchars($_POST['judul']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $tag       = htmlspecialchars($_POST['tag']);
    $status    = 'aktif';
    
    // Proses Upload Gambar
    $gambar_path = 'assets/profil.aset.webp'; // Placeholder default
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $nama_file = time() . '_' . $_FILES['gambar']['name']; // Tambahkan waktu agar nama unik
        $tmp_file  = $_FILES['gambar']['tmp_name'];
        $folder_tujuan = 'uploads/donasi/' . $nama_file;
        
        // Pindahkan file ke folder assets
        if (move_uploaded_file($tmp_file, $folder_tujuan)) {
            $gambar_path = $folder_tujuan;
        }
    }

    $query = "INSERT INTO program_donasi (judul, deskripsi, gambar, tag, status) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$judul, $deskripsi, $gambar_path, $tag, $status]);
    
    // Refresh halaman agar form bersih kembali
    header("Location: admin_donasi.php");
    exit;
}

// B. UBAH STATUS PROGRAM (UPDATE)
if (isset($_GET['toggle_status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status_baru = ($_GET['toggle_status'] == 'aktif') ? 'selesai' : 'aktif';
    
    $query = "UPDATE program_donasi SET status = ? WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$status_baru, $id]);
    
    header("Location: admin_donasi.php");
    exit;
}

// C. HAPUS PROGRAM (DELETE)
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = "DELETE FROM program_donasi WHERE id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    
    header("Location: admin_donasi.php");
    exit;
}

// D. AMBIL SEMUA DATA UNTUK DITAMPILKAN DI TABEL (READ)
$query_tampil = "SELECT * FROM program_donasi ORDER BY id DESC";
$stmt_tampil = $pdo->prepare($query_tampil);
$stmt_tampil->execute();
$data_donasi = $stmt_tampil->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Donasi | Admin Ponpes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef2f5; margin: 0; padding: 0; }
        .header { background: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .header h1 { margin: 0; font-size: 24px; color: #333; }
        .btn-logout { background: #dc3545; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-back { background: #6c757d; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px; }
        
        .container { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; border-top: 5px solid #17a2b8; }
        .card h2 { margin-top: 0; color: #333; border-bottom: 2px solid #eef2f5; padding-bottom: 15px; margin-bottom: 25px; }
        
        /* Form Styling */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; color: #555; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        .btn-submit { background: #17a2b8; color: white; border: none; padding: 12px 25px; font-size: 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-submit:hover { background: #138496; }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        table th { background-color: #f8f9fa; color: #333; }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; color: white; }
        .badge-aktif { background: #28a745; }
        .badge-selesai { background: #6c757d; }
        
        /* Action Buttons */
        .btn-sm { padding: 6px 12px; font-size: 13px; border-radius: 4px; text-decoration: none; color: white; display: inline-block; margin-right: 5px; }
        .btn-toggle { background: #ffc107; color: #000; }
        .btn-delete { background: #dc3545; }
        img.preview-img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-hand-holding-heart" style="color: #17a2b8;"></i> Kelola Program Donasi</h1>
        <div>
            <a href="dashboard_admin.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="logout_admin.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Tambah Program Donasi Baru</h2>
            <form action="admin_donasi.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="judul">Judul Program</label>
                    <input type="text" id="judul" name="judul" class="form-control" required placeholder="Contoh: Pembangunan Masjid">
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi Program</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" required placeholder="Tuliskan tujuan dan penjelasan program..."></textarea>
                </div>
                
                <div class="form-group" style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label for="tag">Label / Tag (Maks. 1 Kata)</label>
                        <input type="text" id="tag" name="tag" class="form-control" required placeholder="Contoh: Urgent, Baru, Populer">
                    </div>
                    <div style="flex: 1;">
                        <label for="gambar">Upload Foto Program (Opsional)</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
                    </div>
                </div>
                
                <button type="submit" name="tambah_program" class="btn-submit">
                    <i class="fas fa-plus-circle"></i> Simpan Program
                </button>
            </form>
        </div>

        <div class="card">
            <h2>Daftar Program Donasi</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Judul Program</th>
                            <th>Tag</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_donasi) > 0): ?>
                            <?php foreach ($data_donasi as $row): ?>
                            <tr>
                                <td><img src="<?= htmlspecialchars($row['gambar']) ?>" class="preview-img" alt="Foto"></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['judul']) ?></strong><br>
                                    <small style="color: #777;"><?= substr(htmlspecialchars($row['deskripsi']), 0, 60) ?>...</small>
                                </td>
                                <td><span style="background: #eef2f5; padding: 4px 8px; border-radius: 4px; font-size: 12px; border: 1px solid #ccc;"><?= htmlspecialchars($row['tag']) ?></span></td>
                                <td>
                                    <?php if ($row['status'] == 'aktif'): ?>
                                        <span class="badge badge-aktif"><i class="fas fa-check-circle"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-selesai"><i class="fas fa-times-circle"></i> Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="admin_donasi.php?toggle_status=<?= $row['status'] ?>&id=<?= $row['id'] ?>" class="btn-sm btn-toggle" title="Ubah Status Aktif/Selesai">
                                        <i class="fas fa-sync-alt"></i>
                                    </a>
                                    <a href="admin_donasi.php?hapus=1&id=<?= $row['id'] ?>" class="btn-sm btn-delete" title="Hapus Permanen" onclick="return confirm('Apakah Anda yakin ingin menghapus program ini?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #777;">Belum ada data program donasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php include 'components/footer.php'; ?>