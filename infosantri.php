<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Data Rekap Santri";
$page_css = "datasantri.css";
$page_js = "datasantri.js";

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="main-content">
    <header class="section-header">
        <h1>Data <span>Santri</span></h1>
        <p>Rekap jumlah santri per kelas berdasarkan program pendidikan</p>
    </header>

    <section class="container">
        <div class="filter-card">
            <label for="programFilter">Pilih Program Pendidikan:</label>
            <select id="programFilter" class="custom-select">
                <option value="Semua">-- Semua Program --</option>
                <option value="TA">TA</option>
                <option value="Ibtidaiyyah">Ibtidaiyyah</option>
                <option value="Mutawasithoh">Mutawasithoh</option>
                <option value="LPBA">LPBA</option>
                <option value="Tsanawiyyah">Tsanawiyyah</option>
                <option value="Tarbiyyatunnisa'">Tarbiyyatunnisa'</option>
                <option value="Khidmah Tholabah">Khidmah Tholabah</option>
            </select>
        </div>

        <div id="statsSummary" class="stats-grid"></div>
        <div id="tableDisplay" class="table-container"></div>
    </section>
</main>

<?php include 'components/footer.php'; ?>