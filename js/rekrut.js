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

// FUNGSI GLOBAL: Buka modal & isi otomatis jabatan
window.bukaModal = function(jobTitle) {
    const modal = document.getElementById("modalRekrutmen");
    const inputPosisi = document.getElementById("inputPosisi");
    
    if (modal && inputPosisi) {
        inputPosisi.value = jobTitle; // Mengisi input dengan nama pekerjaan
        modal.style.display = "block";
        document.body.style.overflow = "hidden"; // Disable scroll background
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('jobWrapper');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    // 1. Render Kartu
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

    // 2. Logika Auto-Scroll (Loop)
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

    // 3. Tombol Navigasi < dan >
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

    // 4. Fitur Drag-to-Scroll (Desktop)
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

    // 5. EVENT LISTENER TUTUP MODAL
    const modal = document.getElementById("modalRekrutmen");
    const closeModalBtn = document.getElementById("closeModal");

    if (closeModalBtn) {
        closeModalBtn.onclick = function() {
            modal.style.display = "none";
            document.body.style.overflow = "auto"; // Aktifkan scroll lagi
        };
    }

    // Tutup jika user klik area gelap di luar kotak modal
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }
    };
});