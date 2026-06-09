<nav class="navbar">
    <div class="container nav-wrapper">
        <a href="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? '#home' : 'index.php'; ?>" class="logo-group-link">
            <div class="logo-group">
                <img src="assets/aset.ibta.lagi.bae.webp" alt="Logo">
                <div class="logo-text">IBNU TAIMIYYAH <br>SUMPIUH</div>
            </div>
        </a>

        <div class="nav-btns" style="display: flex; align-items: center; gap: 15px;">
            <div class="theme-switch-wrapper">
                <label class="theme-switch" for="checkbox">
                    <input type="checkbox" id="checkbox" />
                    <div class="slider round">
                        <i class="fas fa-moon"></i>
                        <i class="fas fa-sun"></i>
                    </div>
                </label>
            </div>
            
            <a href="login_admin.php" style="background-color: #333; color: #fff; padding: 8px 15px; border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: bold; display: flex; align-items: center; gap: 5px; border: 1px solid #555; transition: 0.3s;" onmouseover="this.style.backgroundColor='#555'" onmouseout="this.style.backgroundColor='#333'">
                <i class="fas fa-user-shield"></i> <span class="hide-mobile">Admin</span>
            </a>
            
            <?php if (basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
                <a href="info.php" class="btn-cta">Daftar Sekarang</a>
            <?php endif; ?>
            
            <div class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </div>
</nav>

<style>
@media (max-width: 768px) {
    .hide-mobile { display: none; }
}
</style>

<div id="dropdownMenu" class="dropdown-menu">
    <ul>
        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="info.php"><i class="fas fa-user-plus"></i> PPDB</a></li>
        <li><a href="kurikulum.php"><i class="fas fa-book-open"></i> Kurikulum</a></li>
        <li><a href="rekrut.php"><i class="fas fa-users"></i> Rekrutmen</a></li>
        <li><a href="struktur.php"><i class="fas fa-sitemap"></i> Struktural</a></li>
        <li><a href="infosantri.php"><i class="fas fa-graduation-cap"></i> Info santri</a></li>
        <li><a href="kaldik.php"><i class="fas fa-calendar-alt"></i> Kalender Pendidikan</a></li>
        <li><a href="biaya.php"><i class="fas fa-money-bill-wave"></i> Biaya Pendidikan</a></li>
        <li><a href="donasi.php"><i class="fas fa-hand-holding-heart"></i> Donasi</a></li>
    </ul>
</div>