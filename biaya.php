<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Biaya Pendidikan";
$page_css = "biaya.css";
$page_js = "biaya.js";

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="main-content">
    <header class="section-header">
        <h1>Biaya <span>Pendidikan</span></h1>
        <p>Rincian estimasi biaya pendidikan berdasarkan program pendidikan santri.</p>
    </header>

    <section class="container">
        <div class="filter-card">
            <div class="filter-group">
                <label for="programSelect"><i class="fas fa-filter"></i> Pilih Program:</label>
                <select id="programSelect" class="custom-select">
                    <option value="" selected disabled>-- Pilih Program Pendidikan --</option>
                    <option value="TA">TA</option>
                    <option value="Ibtidaiyyah">Ibtidaiyyah</option>
                    <option value="Mutawasithoh">Mutawasithoh</option>
                    <option value="Tsanawiyyah">Tsanawiyyah</option>
                    <option value="LPBA">LPBA</option>
                    <option value="Tarbiyyatunnisa">Tarbiyyatunnisa'</option>
                </select>
            </div>
        </div>

        <div id="biayaDisplay" class="biaya-grid"></div>

        <div class="note-box">
            <p><i class="fas fa-exclamation-circle"></i> *Biaya dapat berubah sewaktu-waktu sesuai kebijakan yayasan.</p>
        </div>
    </section>
</main>

<?php include 'components/footer.php'; ?>