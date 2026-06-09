<?php
$page_title = "Ponpes Ibnu Taimiyyah Sumpiuh | Rekrutmen Lowongan";
$page_css = "rekrut.css";
//$page_js = "rekrut.js";

include 'components/header.php';
include 'components/navbar.php';
?>

<main class="main-content">
    <div class="section-header">
        <h1>Lowongan <span>Tersedia</span></h1>
        <p>Bergabunglah bersama kami untuk mencetak generasi Rabbani yang unggul dan beraqidah lurus.</p>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; margin: 15px auto; width: 90%; max-width: 800px; border-radius: 5px; text-align: center; border: 1px solid #c3e6cb;">
            <strong>Berhasil!</strong> Data dan berkas lamaran Anda telah terkirim.
        </div>
    <?php elseif(isset($_GET['status']) && $_GET['status'] != 'sukses'): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 15px auto; width: 90%; max-width: 800px; border-radius: 5px; text-align: center; border: 1px solid #f5c6cb;">
            <strong>Gagal!</strong> Terjadi kesalahan saat memproses lamaran.
        </div>
    <?php endif; ?>

    <div class="slider-container">
        <button class="nav-prev" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
        <div class="job-wrapper" id="jobWrapper"></div>
        <button class="nav-next" id="nextBtn"><i class="fas fa-chevron-right"></i></button>
    </div>

    <div id="modalRekrutmen" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); backdrop-filter: blur(3px);">
        <div style="background-color: #fff; margin: 5% auto; padding: 25px; width: 90%; max-width: 600px; border-radius: 10px; position: relative; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-height: 80vh; overflow-y: auto; text-align: left;">
            
            <span id="closeModal" style="position: absolute; right: 20px; top: 15px; cursor: pointer; font-size: 28px; font-weight: bold; color: #333;">&times;</span>
            <h2 style="margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;">Formulir Rekrutmen</h2>
            
            <form action="proses_rekrut.php" method="POST" enctype="multipart/form-data">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Posisi yang Dilamar</label>
                    <input type="text" name="posisi_dilamar" id="inputPosisi" required readonly style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; background-color: #e9ecef; cursor: not-allowed;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Pendidikan Terakhir</label>
                    <input type="text" name="pendidikan_terakhir" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Alamat Lengkap</label>
                    <textarea name="alamat" required rows="3" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;"></textarea>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">No. HP/WhatsApp</label>
                        <input type="number" name="no_hp" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Email Aktif</label>
                        <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Upload Berkas Lamaran (CV/Ijazah - PDF/JPG)</label>
                    <input type="file" name="berkas_lamaran" required accept=".pdf, .jpg, .jpeg, .png" style="width: 100%; padding: 10px; border: 1px dashed #ccc; border-radius: 5px; box-sizing: border-box; background-color: #fafafa;">
                </div>

                <button type="submit" style="width: 100%; padding: 12px; background-color: #007BFF; color: #fff; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer;">Kirim Lamaran</button>
            </form>
        </div>
    </div>
</main>

<script>
const jobs = [
    { title: "Pengasuh Santri Putra", syarat: ["Muslim taat, berakhlak baik", "Usia min.25 tahun", "Mampu membaca Al-Quran dengan baik", "Sabar, telaten dan berjiwa pendidik", "Bersedia tinggal di lingkungan pondok"] },
    { title: "Pengasuh Santri Putri", syarat: ["Muslimah taat, berakhlak baik", "Usia min.25 tahun", "Mampu membaca Al-Quran dengan baik", "Sabar, telaten dan berjiwa pendidik", "Bersedia tinggal di lingkungan pondok"] },
    { title: "Juru Masak", syarat: ["Muslim taat, berakhlak baik", "Mampu masak dalam skala besar", "Mampu menjaga kebersihan dan kesterilan pangan", "Mengerti manajemen bahan & stok", " Komitmen untuk disiplin & konsisten", "Kerja tim & komunikasi"] },
    { title: "Guru Matematika (Ikhwan)", syarat: ["Muslim taat, berakhlak baik", "Lulusan min.S1/sederajat", "Menguasai konsep bukan hafalan", "Kemampuan mengajar", "Berkomitmen untuk disiplin & komitmen"] },
    { title: "Guru Matematika (Akhwat)", syarat: ["Muslimah taat, berakhlak baik", "Lulusan min.S1/sederajat", "Menguasai konsep bukan hafalan", "Kemampuan mengajar", "Berkomitmen untuk disiplin & komitmen"] },
    { title: "Guru Bahasa Inggris (Ikhwan)", syarat: ["Muslim taat, berakhlak baik", "Lulusan min.S1/sederajat", "Menguasai konsep", "Fasih berbahasa Inggris", "Kemampuan mengajar", "Berkomitmen untuk disiplin & komitmen"] },
    { title: "Guru Bahasa Inggris (Akhwat)", syarat: ["Muslimah taat, berakhlak baik", "Lulusan min.S1/sederajat", "Menguasai konsep", "Fasih berbahasa Inggris", "Kemampuan mengajar", "Berkomitmen untuk disiplin & komitmen"] },
    { title: "Guru Pengetahuan Umum", syarat: ["Muslim taat, berakhlak baik", "Lulusan min.S1/sederajat", "Menguasai konsep", "Kemampuan mengajar", "Berkomitmen untuk disiplin & komitmen"] },
    { title: "Security", syarat: ["Muslim taat, berakhlak baik", "Usia min.25 tahun", "Kemampuan mengontrol akses& disiplin prosedur", "Penguasaan daerah & patroli", "Komunikasi & bersikap tegas", "Disiplin & Integritas"] },
    { title: "Office Boy", syarat: ["Muslim taat, berakhlak baik", "Usia min.25 tahun", "Memahami standar kebersihan & higienitas", "Manajemen area & prioritas", "Pengelolaan alat & bahan", "Disiplin, tanggungjawab & konsisten"] },
    { title: "Marbot masjid (Ikhwan)", syarat: ["Muslim taat, berakhlak baik", "Memahami kesucian & kebersihan tempat ibadah", "Kedisiplinan waktu sholat", "Pengelolaan perabotan masjid", "Tanggungjawab & kemandirian", "Pelayanan jemaah"] },
    { title: "Pramuniaga minimarket (Ikhwan)", syarat: ["Muslim taat, berakhlak baik", "Usia min.25 tahun", "Mampu mengoperasionalkan kasir", "Penataan barang", "Kontrol stok & kehilangan", "Menjaga kebersihan toko", "Disiplin & kecepatan kerja", "Komunikasi & kerja tim"] },
    { title: "Pramuniaga (Akhwat)", syarat: ["Muslimah taat, berakhlak baik", "Usia min.25 tahun", "Mampu mengoperasionalkan kasir", "Penataan barang", "Kontrol stok & kehilangan", "Menjaga kebersihan toko", "Disiplin & kecepatan kerja", "Komunikasi & kerja tim"] }
];

window.bukaModal = function(jobTitle) {
    const modal = document.getElementById("modalRekrutmen");
    const inputPosisi = document.getElementById("inputPosisi");
    
    if (modal && inputPosisi) {
        inputPosisi.value = jobTitle; 
        modal.style.display = "block";
        document.body.style.overflow = "hidden"; 
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('jobWrapper');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    const renderJobs = () => {
        wrapper.innerHTML = jobs.map(job => `
            <div class="job-card">
                <div>
                    <h3>${job.title}</h3>
                    <ul class="syarat-list">
                        ${job.syarat.map(s => `<li>${s}</li>`).join('')}
                    </ul>
                </div>
                <button class="btn-daftar" onclick="bukaModal('${job.title}')">
                    Daftar Sekarang
                </button>
            </div>
        `).join('');
    };

    renderJobs();

    let autoScrollInterval;
    const cardWidth = 350;

    const startAutoScroll = () => {
        autoScrollInterval = setInterval(() => {
            if (wrapper.scrollLeft + wrapper.offsetWidth >= wrapper.scrollWidth) {
                wrapper.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                wrapper.scrollBy({ left: cardWidth, behavior: 'smooth' });
            }
        }, 3000);
    };

    const stopAutoScroll = () => clearInterval(autoScrollInterval);
    startAutoScroll();

    wrapper.addEventListener('mouseenter', stopAutoScroll);
    wrapper.addEventListener('mouseleave', startAutoScroll);

    nextBtn.addEventListener('click', () => {
        stopAutoScroll();
        if (wrapper.scrollLeft + wrapper.offsetWidth >= wrapper.scrollWidth) {
            wrapper.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            wrapper.scrollBy({ left: cardWidth, behavior: 'smooth' });
        }
        startAutoScroll();
    });

    prevBtn.addEventListener('click', () => {
        stopAutoScroll();
        if (wrapper.scrollLeft <= 0) {
            wrapper.scrollTo({ left: wrapper.scrollWidth, behavior: 'smooth' });
        } else {
            wrapper.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        }
        startAutoScroll();
    });

    let isDown = false, startX, scrollLeft;
    wrapper.addEventListener('mousedown', (e) => {
        isDown = true; stopAutoScroll();
        wrapper.classList.add('active');
        startX = e.pageX - wrapper.offsetLeft;
        scrollLeft = wrapper.scrollLeft;
    });
    wrapper.addEventListener('mouseleave', () => { isDown = false; });
    wrapper.addEventListener('mouseup', () => { isDown = false; startAutoScroll(); });
    wrapper.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - wrapper.offsetLeft;
        const walk = (x - startX) * 2;
        wrapper.scrollLeft = scrollLeft - walk;
    });

    const modal = document.getElementById("modalRekrutmen");
    const closeModalBtn = document.getElementById("closeModal");

    if (closeModalBtn) {
        closeModalBtn.onclick = function() {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        };
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }
    };
});
</script>

<?php include 'components/footer.php'; ?>