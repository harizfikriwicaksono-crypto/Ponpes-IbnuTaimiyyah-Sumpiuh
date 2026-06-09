<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit;
}
require_once 'config/koneksi.php';

// Cek apakah ada request hapus data
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM data_santri WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin_santri.php");
    exit;
}

// Cek apakah form tambah/edit disubmit
if (isset($_POST['simpan_data'])) {
    $program = htmlspecialchars($_POST['program']);
    $kelas   = htmlspecialchars($_POST['kelas']);
    $jumlah  = (int)$_POST['jumlah'];
    $id      = isset($_POST['id_edit']) ? (int)$_POST['id_edit'] : 0;

    if ($id > 0) {
        // Mode Update
        $stmt = $pdo->prepare("UPDATE data_santri SET program=?, kelas=?, jumlah=? WHERE id=?");
        $stmt->execute([$program, $kelas, $jumlah, $id]);
    } else {
        // Mode Insert
        $stmt = $pdo->prepare("INSERT INTO data_santri (program, kelas, jumlah) VALUES (?, ?, ?)");
        $stmt->execute([$program, $kelas, $jumlah]);
    }
    header("Location: admin_santri.php");
    exit;
}

// Cek jika sedang dalam mode edit untuk mengisi form
$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM data_santri WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Ambil semua data untuk tabel dan KELOMPOKKAN berdasarkan program
$stmt_tampil = $pdo->query("SELECT * FROM data_santri ORDER BY program ASC, kelas ASC");
$semua_data = $stmt_tampil->fetchAll(PDO::FETCH_ASSOC);

// Logika Grouping Data di PHP
$data_terkelompok = [];
foreach ($semua_data as $row) {
    $nama_program = $row['program'];
    // Jika array program belum ada, buat penampung baru
    if (!isset($data_terkelompok[$nama_program])) {
        $data_terkelompok[$nama_program] = [];
    }
    // Masukkan data kelas ke dalam penampung program tersebut
    $data_terkelompok[$nama_program][] = $row;
}

include 'components/header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Santri | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef2f5; margin: 0; }
        .header { background: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; padding: 30px; border-radius: 10px; margin-bottom: 30px; border-top: 5px solid #20c997; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #555; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;}
        .btn { padding: 10px 15px; border: none; border-radius: 5px; color: white; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #20c997; font-weight: bold; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #ffc107; color: #000; }
        
        /* Styling Tabel Terpisah */
        .program-section { margin-top: 30px; border: 1px solid #eee; border-radius: 8px; overflow: hidden; }
        .program-header { background: #f8f9fa; padding: 15px 20px; border-bottom: 2px solid #20c997; display: flex; justify-content: space-between; align-items: center;}
        .program-header h3 { margin: 0; color: #333; }
        .badge-total { background: #20c997; color: white; padding: 5px 12px; border-radius: 20px; font-size: 14px; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 20px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #fff; color: #666; font-size: 14px; text-transform: uppercase; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #fdfdfd; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size: 24px;"><i class="fas fa-users" style="color:#20c997;"></i> Kelola Rekap Santri</h1>
        <a href="dashboard_admin.php" class="btn" style="background:#6c757d;">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="card">
            <h2 style="margin-top:0;"><?= $edit_data ? 'Edit Data Kelas' : 'Tambah Data Kelas Baru' ?></h2>
            <form action="admin_santri.php" method="POST">
                <?php if($edit_data): ?>
                    <input type="hidden" name="id_edit" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Nama Program</label>
                    <input type="text" name="program" class="form-control" required placeholder="Contoh: Ibtidaiyyah Putra" value="<?= $edit_data ? htmlspecialchars($edit_data['program']) : '' ?>">
                </div>
                <div style="display:flex; gap: 20px;">
                    <div class="form-group" style="flex: 2;">
                        <label>Nama Kelas</label>
                        <input type="text" name="kelas" class="form-control" required placeholder="Contoh: 1A" value="<?= $edit_data ? htmlspecialchars($edit_data['kelas']) : '' ?>">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Jumlah Santri</label>
                        <input type="number" name="jumlah" class="form-control" required min="0" value="<?= $edit_data ? $edit_data['jumlah'] : '0' ?>">
                    </div>
                </div>
                <button type="submit" name="simpan_data" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Simpan Perubahan' : 'Tambah Data' ?>
                </button>
                <?php if($edit_data): ?>
                    <a href="admin_santri.php" class="btn" style="background:#6c757d; margin-left: 10px;">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Daftar Rekap Santri Saat Ini</h2>
            
            <?php if(empty($data_terkelompok)): ?>
                <p style="color: #777; text-align: center; padding: 20px;">Belum ada data santri yang diinput.</p>
            <?php else: ?>
                <?php foreach($data_terkelompok as $nama_program => $daftar_kelas): ?>
                    <?php 
                        // Hitung total santri per program untuk header
                        $total_per_program = array_sum(array_column($daftar_kelas, 'jumlah')); 
                    ?>
                    <div class="program-section">
                        <div class="program-header">
                            <h3><i class="fas fa-folder-open" style="color: #20c997; margin-right: 8px;"></i> <?= htmlspecialchars($nama_program) ?></h3>
                            <span class="badge-total">Total: <?= $total_per_program ?> Santri</span>
                        </div>
                        <table>
                            <tr>
                                <th>Nama Kelas</th>
                                <th>Jumlah Santri</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                            <?php foreach($daftar_kelas as $row): ?>
                            <tr>
                                <td>Kelas <?= htmlspecialchars($row['kelas']) ?></td>
                                <td><strong><?= $row['jumlah'] ?></strong> orang</td>
                                <td>
                                    <a href="admin_santri.php?edit=<?= $row['id'] ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="admin_santri.php?hapus=1&id=<?= $row['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Hapus kelas ini?');" title="Hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
<?php include 'components/footer.php'; ?>