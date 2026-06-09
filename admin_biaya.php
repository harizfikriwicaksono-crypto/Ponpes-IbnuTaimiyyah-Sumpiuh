<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit;
}
require_once 'config/koneksi.php';

// Hapus Data
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM data_biaya WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin_biaya.php");
    exit;
}

// Simpan/Edit Data
if (isset($_POST['simpan_data'])) {
    $program    = htmlspecialchars($_POST['program']);
    $kategori   = htmlspecialchars($_POST['kategori']);
    $nama_biaya = htmlspecialchars($_POST['nama_biaya']);
    $nominal    = (int)$_POST['nominal'];
    $id         = isset($_POST['id_edit']) ? (int)$_POST['id_edit'] : 0;

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE data_biaya SET program=?, kategori=?, nama_biaya=?, nominal=? WHERE id=?");
        $stmt->execute([$program, $kategori, $nama_biaya, $nominal, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO data_biaya (program, kategori, nama_biaya, nominal) VALUES (?, ?, ?, ?)");
        $stmt->execute([$program, $kategori, $nama_biaya, $nominal]);
    }
    header("Location: admin_biaya.php");
    exit;
}

// Mode Edit Form
$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM data_biaya WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Ambil data untuk Tabel
$stmt_tampil = $pdo->query("SELECT * FROM data_biaya ORDER BY program ASC, kategori ASC, id ASC");
$semua_data = $stmt_tampil->fetchAll(PDO::FETCH_ASSOC);

// Logika Grouping (Program -> Kategori)
$data_terkelompok = [];
foreach ($semua_data as $row) {
    $prog = $row['program'];
    $kat = $row['kategori'];
    if (!isset($data_terkelompok[$prog])) $data_terkelompok[$prog] = [];
    if (!isset($data_terkelompok[$prog][$kat])) $data_terkelompok[$prog][$kat] = [];
    $data_terkelompok[$prog][$kat][] = $row;
}

include 'components/header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Biaya | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef2f5; margin: 0; }
        .header { background: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; padding: 30px; border-radius: 10px; margin-bottom: 30px; border-top: 5px solid #6f42c1; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #555; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 10px 15px; border: none; border-radius: 5px; color: white; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; }
        .btn-primary { background: #6f42c1; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #ffc107; color: #000; }
        
        .program-section { margin-top: 30px; border: 1px solid #eee; border-radius: 8px; overflow: hidden; }
        .program-header { background: #f8f9fa; padding: 15px 20px; border-bottom: 2px solid #6f42c1; display: flex; justify-content: space-between; align-items: center;}
        .kategori-title { background: #6f42c1; color: white; padding: 8px 15px; font-size: 14px; text-transform: uppercase; margin: 0;}
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 20px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #fff; color: #666; font-size: 14px; text-transform: uppercase; }
        tr:hover { background: #fdfdfd; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size: 24px;"><i class="fas fa-file-invoice-dollar" style="color:#6f42c1;"></i> Kelola Rincian Biaya</h1>
        <a href="dashboard_admin.php" class="btn" style="background:#6c757d;">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="card">
            <h2 style="margin-top:0;"><?= $edit_data ? 'Edit Rincian Biaya' : 'Tambah Rincian Biaya Baru' ?></h2>
            <form action="admin_biaya.php" method="POST">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id_edit" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>
                
                <div style="display:flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Program</label>
                        <select name="program" class="form-control" required>
                            <option value="TA" <?= ($edit_data && $edit_data['program'] == 'TA') ? 'selected' : '' ?>>TA</option>
                            <option value="Ibtidaiyyah" <?= ($edit_data && $edit_data['program'] == 'Ibtidaiyyah') ? 'selected' : '' ?>>Ibtidaiyyah</option>
                            <option value="Mutawasithoh" <?= ($edit_data && $edit_data['program'] == 'Mutawasithoh') ? 'selected' : '' ?>>Mutawasithoh</option>
                            <option value="Tsanawiyyah" <?= ($edit_data && $edit_data['program'] == 'Tsanawiyyah') ? 'selected' : '' ?>>Tsanawiyyah</option>
                            <option value="LPBA" <?= ($edit_data && $edit_data['program'] == 'LPBA') ? 'selected' : '' ?>>LPBA</option>
                            <option value="Tarbiyyatunnisa" <?= ($edit_data && $edit_data['program'] == 'Tarbiyyatunnisa') ? 'selected' : '' ?>>Tarbiyyatunnisa</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Kategori Santri</label>
                        <select name="kategori" class="form-control" required>
                            <option value="putra" <?= ($edit_data && $edit_data['kategori'] == 'putra') ? 'selected' : '' ?>>Putra</option>
                            <option value="putri" <?= ($edit_data && $edit_data['kategori'] == 'putri') ? 'selected' : '' ?>>Putri</option>
                            <option value="laju" <?= ($edit_data && $edit_data['kategori'] == 'laju') ? 'selected' : '' ?>>Laju</option>
                            <option value="asrama" <?= ($edit_data && $edit_data['kategori'] == 'asrama') ? 'selected' : '' ?>>Asrama</option>
                            <option value="umum" <?= ($edit_data && $edit_data['kategori'] == 'umum') ? 'selected' : '' ?>>Umum (Tidak dipisah)</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex; gap: 20px;">
                    <div class="form-group" style="flex: 2;">
                        <label>Nama/Jenis Biaya</label>
                        <input type="text" name="nama_biaya" class="form-control" required placeholder="Contoh: Seragam, SPP Bulanan" value="<?= $edit_data ? htmlspecialchars($edit_data['nama_biaya']) : '' ?>">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Nominal (Rp)</label>
                        <input type="number" name="nominal" class="form-control" required min="0" value="<?= $edit_data ? $edit_data['nominal'] : '' ?>">
                    </div>
                </div>
                <button type="submit" name="simpan_data" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Simpan Perubahan' : 'Tambah Biaya' ?>
                </button>
                <?php if($edit_data): ?>
                    <a href="admin_biaya.php" class="btn" style="background:#6c757d; margin-left: 10px;">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Daftar Rincian Biaya Saat Ini</h2>
            <?php if(empty($data_terkelompok)): ?>
                <p style="text-align:center; color:#777;">Belum ada data biaya.</p>
            <?php else: ?>
                <?php foreach($data_terkelompok as $nama_program => $daftar_kategori): ?>
                    <div class="program-section">
                        <div class="program-header">
                            <h3 style="margin:0;"><i class="fas fa-graduation-cap" style="color: #6f42c1; margin-right: 8px;"></i> <?= htmlspecialchars($nama_program) ?></h3>
                        </div>
                        <?php foreach($daftar_kategori as $nama_kategori => $items): ?>
                            <?php if($nama_kategori !== 'umum'): ?>
                                <h4 class="kategori-title">Kategori: <?= htmlspecialchars($nama_kategori) ?></h4>
                            <?php endif; ?>
                            <table>
                                <tr>
                                    <th style="width: 50%;">Jenis Biaya</th>
                                    <th>Nominal</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                                <?php 
                                $total = 0;
                                foreach($items as $row): 
                                    $total += $row['nominal'];
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nama_biaya']) ?></td>
                                    <td><strong>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></strong></td>
                                    <td>
                                        <a href="admin_biaya.php?edit=<?= $row['id'] ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;"><i class="fas fa-edit"></i></a>
                                        <a href="admin_biaya.php?hapus=1&id=<?= $row['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Hapus item biaya ini?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr style="background:#f8f9fa;">
                                    <td style="text-align:right; font-weight:bold;">Total Estimasi:</td>
                                    <td colspan="2" style="color:#6f42c1; font-weight:bold;">Rp <?= number_format($total, 0, ',', '.') ?></td>
                                </tr>
                            </table>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php include 'components/footer.php'; ?>