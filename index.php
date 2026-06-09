<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Salafiyyah";
$page_css = "style.css";
$page_js = "script.js";


include 'config/koneksi.php';
include 'components/header.php';
include 'components/navbar.php';
?>

<header id="home" class="hero">
    <div class="container hero-container">
        <div class="hero-content">
            <span class="badge">ASSALAMU'ALAIKUM WARAHMATULLAHI WABARAKATUH</span>
            <h1>Pondok Pesantren Salafiyyah </h1>
            <h2><span>IBNU TAIMIYYAH</span></h2>
            <p>Membentuk karakter santri yang unggul dalam hafalan Al-Qur'an, mahir berbahasa Arab, dan memahami isi Al-Qur'an dan As-Sunnah.</p>
            <div class="hero-btns">
                <a href="#program" class="btn-primary">Jelajahi Program</a>
            </div>
        </div>
    </div>
</header>

<section id="tentang" class="section">
    <div class="container">
        <div class="section-grid">
            <div class="about-img">
                <img src="assets/aset.ibta.lagi.bae.webp" alt="Tentang Kami">
            </div>
            <div class="about-text">
                <h2 class="section-title">Membangun Masa Depan Sejak <span>1995</span></h2>
                <p>Yayasan Pondok Pesantren Ibnu Taimiyyah adalah institusi pendidikan Islam yang berfokus pada integrasi kurikulum nasional dan kepesantrenan.</p>
                <div class="vismis">
                    <div class="vismis-item">
                        <h4>Visi</h4>
                        <p>Mewujudkan generasi Qur'ani yang beriman, bertaqwa, dan berprestasi dalam ilmu pengetahuan dan teknologi di atas bimbingan Salafush Shalih.</p>
                    </div>
                    <div class="vismis-item">
                        <h4>Misi</h4>
                        <p>Melahirkan generasi Qur’ani yang disiplin beribadah, berbudi pekerti luhur, dan unggul dalam prestasi serta kemandirian.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="program" class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Program <span>Pendidikan</span></h2>
            <p>Jenjang pendidikan formal yang kami sediakan untuk para santri.</p>
        </div>
        <div class="grid-4">
            <div class="program-card">
                <i class="fas fa-child"></i>
                <h3>Tarbiyyatul Athfal (TK)</h3>
                <p>Pendidikan anak usia dini berbasis pembiasaan karakter Islami.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-book"></i>
                <h3>Ibtidaiyyah (SD)</h3>
                <p>Fokus pada dasar-dasar syariat dan literasi bahasa.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-user-graduate"></i>
                <h3>Mutawasithoh/ <br> <span> LPBA (SMP) </span></h3>
                <p>Pendalaman Tahfidz, bahasa Arab, dan persiapan akademik tingkat menengah.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-award"></i>
                <h3>Tsanawiyyah/ <br> <span>Tarbiyyatunnisa' (SMA)</span> </h3>
                <p>Persiapan universitas dalam & luar negeri dengan kurikulum KMI.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-book"></i>
                <h3>I'dad Lughawiy<br> <span>(SMP & SMA)</span> </h3>
                <p>Jenjang persiapan dasar bahasa arab untuk pembelajaran di tingkat selanjutnya.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-user-graduate"></i>
                <h3>Khidmah <span>Tholabah (SMA)</span> </h3>
                <p>Pengabdian untuk lingkungan pondok dan masyarakat.</p>
            </div>
        </div>
    </div>
</section>

<section id="fasilitas" class="section bg-light">
    <div class="container">
        <div class="section-header">
            <i class="fas fa-mosque" style="color: var(--gold); font-size: 2rem; margin-bottom: 15px;"></i>
            <h2 class="section-title center">Fasilitas <span>Pondok</span></h2>
            <p>Kami menyediakan beberapa fasilitas untuk menunjang kehidupan santri selama di pondok pesantren</p>
            <div class="filter-btns">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="asrama">Asrama</button>
                <button class="filter-btn" data-filter="kelas">Kelas</button>
                <button class="filter-btn" data-filter="masjid">Masjid</button>
                <button class="filter-btn" data-filter="lapangan">Lapangan</button>
                <button class="filter-btn" data-filter="lab-komp">Lab.Komputer</button>
                <button class="filter-btn" data-filter="tempat-makan">Tempat makan</button>
                <button class="filter-btn" data-filter="perpus">Perpustakaan</button>
                <button class="filter-btn" data-filter="uks">UKS</button>
            </div>
        </div>
        <div class="swiper fasilitas-slider">
            <div class="swiper-wrapper">
    <?php
    $stmt = $pdo->query("SELECT * FROM fasilitas ORDER BY id DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
    <div class="swiper-slide gallery-item <?= htmlspecialchars($row['kategori']) ?>">
        <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
        <div class="overlay"><span><?= htmlspecialchars($row['nama']) ?></span></div>
    </div>
    <?php endwhile; ?>
</div>
            
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next" style="color: var(--gold)"></div>
            <div class="swiper-button-prev" style="color: var(--gold)"></div>
        </div>
    </div>
</section>

<section id="pengajar" class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title center">Dewan <span>Asatidzah</span></h2>
            <p>Dibimbing oleh para asatidz lulusan universitas dalam dan luar negeri yang berkualitas dan berpaham salaf</p>
        </div>

        <div class="swiper teacher-slider">
            <div class="swiper-wrapper">
    <?php
    $stmt = $pdo->query("SELECT * FROM pengajar ORDER BY id ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
    <div class="swiper-slide">
        <div class="teacher-card">
            <div class="teacher-img-wrapper">
                <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
            </div>
            <h3><?= htmlspecialchars($row['nama']) ?></h3>
            <span class="specialist"><?= htmlspecialchars($row['jabatan']) ?></span>
            <p class="desc"><?= nl2br(htmlspecialchars($row['lulusan'])) ?></p>
            <div class="teacher-footer">
                <button class="btn-view-profile" onclick="openTeacherModal('<?= addslashes($row['nama']) ?>', '<?= addslashes($row['jabatan']) ?>', '<?= addslashes($row['deskripsi']) ?>')">
                    Lihat Profil <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<section id="testimoni" class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Testimoni <span>Alumni</span></h2>
            <p>Apa kata mereka yang telah menempuh pendidikan di Pondok Pesantren Ibnu Taimiyyah Sumpiuh.</p>
        </div>

        <div class="swiper alumni-slider">
            <div class="swiper-wrapper">
    <?php
    $stmt = $pdo->query("SELECT * FROM testimoni ORDER BY id DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
    <div class="swiper-slide">
        <div class="testi-card">
            <div class="testi-content">
                <i class="fas fa-quote-left"></i>
                <p><?= nl2br(htmlspecialchars($row['pesan'])) ?></p>
            </div>
            <div class="testi-user">
                <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
                <div class="user-info">
                    <h4><?= htmlspecialchars($row['nama']) ?></h4>
                    <span><?= htmlspecialchars($row['info_angkatan']) ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<div id="teacherModal" class="modal">
    <div class="modal-content glass-effect">
        <span class="close-modal">×</span>
        <div class="modal-body">
            <div class="modal-img">
                <img src="assets/profil.aset.webp" id="modalImg">
            </div>
            <div class="modal-info">
                <h2 id="modalName">Nama Ustadz</h2>
                <span id="modalSpecialist" class="badge-gold">Jabatan</span>
                <hr>
                <p id="modalDesc">Deskripsi lengkap akan muncul di sini...</p>
                <div class="modal-social">
                    <a href="#"><i class="fab fa-whatsapp"></i> Tanya Jawab</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>