<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit;
}
require_once 'config/koneksi.php';

// 1. PROSES HAPUS DATA
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM kalender_akademik WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin_kaldik.php");
    exit;
}

// 2. PROSES SIMPAN / EDIT DATA
if (isset($_POST['simpan_data'])) {
    $tahun     = htmlspecialchars($_POST['tahun']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $id        = isset($_POST['id_edit']) ? (int)$_POST['id_edit'] : 0;
    
    $gambar_path = isset($_POST['gambar_lama']) ? $_POST['gambar_lama'] : 'uploads/kaldik/kaldik.webp';

    // Logika Upload Gambar Baru jika ada
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $nama_file = 'kaldik_' . time() . '_' . $_FILES['gambar']['name'];
        $tmp_file  = $_FILES['gambar']['tmp_name'];
        $folder_tujuan = 'uploads/kaldik/' . $nama_file;
        
        if (move_uploaded_file($tmp_file, $folder_tujuan)) {
            $gambar_path = $folder_tujuan;
        }
    }

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE kalender_akademik SET tahun=?, gambar=?, deskripsi=? WHERE id=?");
        $stmt->execute([$tahun, $gambar_path, $deskripsi, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO kalender_akademik (tahun, gambar, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$tahun, $gambar_path, $deskripsi]);
    }
    header("Location: admin_kaldik.php");
    exit;
}

// 3. AMBIL DATA FORM EDIT
$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM kalender_akademik WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 4. AMBIL SEMUA DATA UNTUK TABEL
$stmt_tampil = $pdo->query("SELECT * FROM kalender_akademik ORDER BY tahun DESC");
$semua_kalender = $stmt_tampil->fetchAll(PDO::FETCH_ASSOC);

include 'components/header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kalender Pendidikan | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef2f5; margin: 0; }
        .header { background: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; padding: 30px; border-radius: 10px; margin-bottom: 30px; border-top: 5px solid #e83e8c; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #555; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 10px 15px; border: none; border-radius: 5px; color: white; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; }
        .btn-primary { background: #e83e8c; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #ffc107; color: #000; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 20px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        .preview-thumb { width: 80px; height: auto; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size: 24px;"><i class="fas fa-calendar-alt" style="color:#e83e8c;"></i> Kelola Kalender Pendidikan</h1>
        <a href="dashboard_admin.php" class="btn" style="background:#6c757d;">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="card">
            <h2 style="margin-top:0;"><?= $edit_data ? 'Edit Kalender Akademik' : 'Unggah Kalender Akademik Baru' ?></h2>
            <form action="admin_kaldik.php" method="POST" enctype="multipart/form-data">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id_edit" value="<?= $edit_data['id'] ?>">
                    <input type="hidden" name="box_gambar_lama" value="<?= $edit_data['gambar'] ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Tahun Ajaran</label>
                    <input type="text" name="tahun" class="form-control" required placeholder="Contoh: 2026/2027" value="<?= $edit_data ? htmlspecialchars($edit_data['tahun']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label>Catatan Penting / Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Tuliskan keterangan kalender akademik..."><?= $edit_data ? htmlspecialchars($edit_data['deskripsi']) : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label>Pilih File Gambar Kalender (Format: JPG/PNG/WEBP)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*" <?= $edit_data ? '' : 'required' ?>>
                </div>
                
                <button type="submit" name="simpan_data" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Simpan Perubahan' : 'Simpan & Publikasikan' ?>
                </button>
                <?php if($edit_data): ?>
                    <a href="admin_kaldik.php" class="btn" style="background:#6c757d; margin-left: 10px;">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Daftar Kalender di Database</h2>
            <table>
                <tr>
                    <th>Gambar</th>
                    <th>Tahun Ajaran</th>
                    <th>Keterangan / Catatan</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
                <?php if(count($semua_kalender) > 0): ?>
                    <?php foreach($semua_kalender as $row): ?>
                    <tr>
                        <td><a href="<?= htmlspecialchars($row['gambar']) ?>" target="_blank"><img src="<?= htmlspecialchars($row['gambar']) ?>" class="preview-thumb" alt="Kaldik"></a></td>
                        <td><strong>Tahun Ajaran <?= htmlspecialchars($row['tahun']) ?></strong></td>
                        <td><small style="color:#555;"><?= htmlspecialchars($row['deskripsi']) ?></small></td>
                        <td>
                            <a href="admin_kaldik.php?edit=<?= $row['id'] ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-edit"></i> Edit</a>
                            <a href="admin_kaldik.php?hapus=1&id=<?= $row['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Hapus data kalender ini?');"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; color:#777;">Belum ada berkas kalender pendidikan.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</body>
</html>
<?php include 'components/footer.php'; ?>