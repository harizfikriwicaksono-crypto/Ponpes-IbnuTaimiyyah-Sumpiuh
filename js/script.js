// ============================================================
// GLOBAL FUNCTIONS (harus di luar DOMContentLoaded agar bisa
// dipanggil dari atribut onclick di HTML)
// ============================================================

// Fungsi Membuka Modal Pengajar
window.openTeacherModal = function(name, specialist, desc) {
    const modal = document.getElementById("teacherModal");
    const modalName = document.getElementById("modalName");
    const modalSpecialist = document.getElementById("modalSpecialist");
    const modalDesc = document.getElementById("modalDesc");

    if (modal && modalName && modalSpecialist && modalDesc) {
        modalName.innerText = name;
        modalSpecialist.innerText = specialist;
        modalDesc.innerText = desc;
        modal.style.display = "block";
        document.body.style.overflow = "hidden";
    }
};

// Fungsi tombol selesai pada popup sukses pendaftaran.
window.closeSuccess = function() {
    const successPopup = document.getElementById('successPopup');
    if (successPopup) successPopup.style.display = 'none';
    window.history.replaceState({}, document.title, window.location.pathname);
};

// ============================================================
// SATU DOMContentLoaded — semua logika halaman ada di sini
// ============================================================
document.addEventListener('DOMContentLoaded', () => {

    // --- 1. SMOOTH SCROLL untuk anchor link (#) ---
    const links = document.querySelectorAll('a[href^="#"]');
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === "#") return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const navbarHeight = 80;
                const targetPosition = targetElement.offsetTop - navbarHeight;
                window.scrollTo({ top: targetPosition, behavior: 'smooth' });

                // Tutup dropdown mobile jika terbuka
                const dropdown = document.getElementById('dropdownMenu');
                const menuToggle = document.getElementById('menuToggle');
                if (dropdown && dropdown.classList.contains('active')) {
                    dropdown.classList.remove('active');
                    if (menuToggle) menuToggle.classList.remove('active');
                }
            }
        });
    });

    // --- 2. FILTER GALERI FASILITAS + SWIPER ---
    const swiperContainer = document.querySelector('.fasilitas-slider');
    if (swiperContainer) {
        const swiperWrapper = swiperContainer.querySelector('.swiper-wrapper');
        const allSlides = Array.from(swiperWrapper.querySelectorAll('.swiper-slide'));

        let fasilitasSwiper;
        const initSwiper = (itemCount) => {
            if (fasilitasSwiper) fasilitasSwiper.destroy(true, true);
            fasilitasSwiper = new Swiper('.fasilitas-slider', {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: itemCount > 3,
                autoplay: { delay: 3000, disableOnInteraction: false },
                grabCursor: true,
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                breakpoints: {
                    640: { slidesPerView: 2 },
                    1024: { slidesPerView: 3 }
                }
            });
        };

        initSwiper(allSlides.length);

        const filterBtns = document.querySelectorAll('.filter-btn');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filterValue = this.getAttribute('data-filter');
                const filteredSlides = filterValue === 'all'
                    ? allSlides
                    : allSlides.filter(s => s.classList.contains(filterValue));

                swiperWrapper.innerHTML = '';
                filteredSlides.forEach(slide => swiperWrapper.appendChild(slide.cloneNode(true)));
                initSwiper(filteredSlides.length);
            });
        });
    }

    // --- 3. SWIPER ALUMNI ---
    if (document.querySelector('.alumni-slider')) {
        new Swiper('.alumni-slider', {
            slidesPerView: 2,
            centeredSlides: true,
            spaceBetween: 5,
            loop: true,
            grabCursor: true,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true, dynamicBullets: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            breakpoints: {
                768: { slidesPerView: 2.2, centeredSlides: true, spaceBetween: 10 },
                1024: { slidesPerView: 3, centeredSlides: true, spaceBetween: 15 }
            }
        });
    }

    // --- 4. SWIPER PENGAJAR ---
    if (document.querySelector('.teacher-slider')) {
        new Swiper('.teacher-slider', {
            slidesPerView: 1.2,
            centeredSlides: true,
            spaceBetween: 20,
            loop: true,
            grabCursor: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true, dynamicBullets: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            breakpoints: {
                640:  { slidesPerView: 1.8, centeredSlides: true, spaceBetween: 24 },
                1024: { slidesPerView: 2.8, centeredSlides: true, spaceBetween: 30 }
            }
        });
    }

    // --- 5. MODAL PENGAJAR — tutup dengan tombol X atau klik luar ---
    const teacherModal = document.getElementById("teacherModal");
    const closeBtn = document.querySelector(".close-modal");
    if (teacherModal && closeBtn) {
        closeBtn.onclick = () => {
            teacherModal.style.display = "none";
            document.body.style.overflow = "auto";
        };
        window.onclick = (event) => {
            if (event.target === teacherModal) {
                teacherModal.style.display = "none";
                document.body.style.overflow = "auto";
            }
        };
    }

    // --- 6. FORM MULTI-STEP (hanya aktif di daftar.php) ---
    const form = document.getElementById('multiStepForm');
    if (form) {
        let currentStep = 1;
        const steps = document.querySelectorAll('.form-step');
        const stepperItems = document.querySelectorAll('.stepper-item');
        const btnNext = document.getElementById('btnNext');
        const btnPrev = document.getElementById('btnPrev');
        const btnSubmit = document.getElementById('btnSubmit');
        const progSelect = document.getElementById('program-select');
        const genderRadios = document.querySelectorAll('input[name="gender"]');

        const programList = {
            "Ikhwan": ["TA", "Ibtidaiyyah", "Mutawasithoh", "Tsanawiyyah"],
            "Akhwat": ["TA", "Ibtidaiyyah", "LPBA (Bahasa Arab)", "TN (Tarbiyatun Nisa')"]
        };

        // A. Update dropdown program berdasarkan gender
        const updateProgram = (gender) => {
            if (!progSelect) return;
            progSelect.innerHTML = '<option value="" disabled selected>Pilih Program...</option>';
            programList[gender].forEach(p => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.textContent = p;
                progSelect.appendChild(opt);
            });
        };
        genderRadios.forEach(r => r.addEventListener('change', (e) => updateProgram(e.target.value)));
        updateProgram("Ikhwan");

        // B. Render summary verifikasi di step 5
        // PERBAIKAN BUG: deklarasi 'html' dipindah ke atas, fileCount digunakan setelahnya
        const renderSummary = () => {
            const summaryDiv = document.getElementById('summary-data');
            const formData = new FormData(form);
            const fileInput = document.getElementById('fileIjazah');
            const fileCount = fileInput ? fileInput.files.length : 0;

            const labelMap = {
                'nama': 'Nama Lengkap', 'nik': 'NIK',
                'tempat_lahir': 'Tempat Lahir', 'tgl_lahir': 'Tanggal Lahir',
                'alamat': 'Alamat', 'gender': 'Jenis Kelamin',
                'hp': 'WhatsApp Santri', 'email': 'Email',
                'nama_ayah': 'Nama Ayah', 'nama_ibu': 'Nama Ibu',
                'hp_wali': 'WhatsApp Orang Tua', 'asal_sekolah': 'Asal Sekolah',
                'program': 'Program Pilihan'
            };

            // Deklarasi html duluan, baru diisi
            let html = `
                <h3 style="color: var(--gold); margin-bottom: 20px; font-family: 'Playfair Display', serif;">
                    <i class="fas fa-clipboard-check"></i> Verifikasi Data Pendaftaran
                </h3>
                <div class="summary-grid">
            `;

            formData.forEach((value, key) => {
                if (labelMap[key] && value) {
                    html += `
                        <div class="summary-item">
                            <label>${labelMap[key]}</label>
                            <p>${value}</p>
                        </div>
                    `;
                }
            });

            // Tampilkan jumlah file setelah html sudah ada
            if (fileCount > 0) {
                html += `
                    <div class="summary-item">
                        <label>Dokumen Terlampir</label>
                        <p>${fileCount} File</p>
                    </div>
                `;
            }

            html += '</div>';
            summaryDiv.innerHTML = html;
        };

        // C. Update tampilan step
        const updateUI = () => {
            steps.forEach((s, idx) => s.classList.toggle('active', idx + 1 === currentStep));
            stepperItems.forEach((item, idx) => item.classList.toggle('active', idx < currentStep));
            btnPrev.style.display = currentStep === 1 ? 'none' : 'inline-block';
            if (currentStep === 5) {
                btnNext.style.display = 'none';
                btnSubmit.style.display = 'inline-block';
                renderSummary();
            } else {
                btnNext.style.display = 'inline-block';
                btnSubmit.style.display = 'none';
            }
        };

        const validateCurrentStep = () => {
            const activeStep = document.querySelector('.form-step.active');
            if (!activeStep) return true;

            const fields = activeStep.querySelectorAll('input, select, textarea');
            for (const field of fields) {
                if (!field.checkValidity()) {
                    field.reportValidity();
                    return false;
                }
            }

            return true;
        };

        btnNext.addEventListener('click', () => {
            if (!validateCurrentStep()) return;
            if (currentStep < 5) {
                currentStep++;
                updateUI();
            }
        });

        btnPrev.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                updateUI();
            }
        });

        // D. Popup konfirmasi & submit
        const confirmPopup = document.getElementById('confirmPopup');
        
        const btnCancel = document.getElementById('cancelSend');
        const btnFinal = document.getElementById('finalConfirm');

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            if (confirmPopup) {
                confirmPopup.style.display = 'flex';
            } else {
                HTMLFormElement.prototype.submit.call(form);
            }
        });

        if (btnCancel && confirmPopup) {
            btnCancel.addEventListener('click', () => {
                confirmPopup.style.display = 'none';
            });
        }

        if (btnFinal) {
            btnFinal.addEventListener('click', () => {
                if (confirmPopup) confirmPopup.style.display = 'none';
                HTMLFormElement.prototype.submit.call(form);
            });
        }

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'sukses') {
            const successPopup = document.getElementById('successPopup');
            if (successPopup) {
                successPopup.style.display = 'flex';
            }
        }
    }

    // --- 7. FILE UPLOAD DISPLAY (hanya aktif di daftar.php) ---
    const fileInput = document.getElementById('fileIjazah');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const display = document.getElementById('fileNameDisplay');
            const files = this.files;
            if (files.length > 0) {
                display.innerHTML = files.length === 1
                    ? `<span style="color:var(--gold)">📄 ${files[0].name}</span>`
                    : `<span style="color:var(--gold)">🗂️ ${files.length} File dipilih</span>`;
            } else {
                display.innerText = "Tarik file ke sini atau klik untuk pilih";
            }
        });
    }

}); // akhir DOMContentLoaded