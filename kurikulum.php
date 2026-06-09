<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Kurikulum Akademik";
$page_css = "kurikulum.css";
$page_js = "kurikulum.js";

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="container main-content">
    <section class="section-header">
        <h1>Kurikulum <span>Pendidikan</span></h1>
        <p>Silakan pilih jenjang pendidikan untuk melihat detail mata pelajaran per tahun.</p>
    </section>

    <div class="selector-wrapper">
        <div class="input-group">
            <label for="program-select">Pilih Program Pendidikan</label>
            <select id="program-select" class="modern-select">
                <option value="" disabled selected>-- Pilih Program --</option>
                <option value="TA">Tarbiyyatul Athfal (TA)</option>
                <option value="Ibtidaiyyah">Ibtidaiyyah</option>
                <option value="Mutawasithoh">Mutawasithoh</option>
                <option value="LPBA">LPBA</option>
                <option value="Tsanawiyyah">Tsanawiyyah</option>
                <option value="TN">Tarbiyatun Nisa' (TN)</option>
                <option value="Idad">I'dad Lughawiyyah</option>
            </select>
        </div>
    </div>

    <div id="curriculum-display" class="curriculum-grid">
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <p>Pilih program untuk menampilkan kurikulum</p>
        </div>
    </div>
</main>

<?php include 'components/footer.php'; ?>