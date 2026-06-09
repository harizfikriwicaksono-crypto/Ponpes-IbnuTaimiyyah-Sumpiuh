// DATA KURIKULUM (JSON Object)
const dataKurikulum = {
    TA: {
        "Tahun 1": ["Literasi & Bahasa", "Numerasi", "Sains & Lingkungan" ,"Seni & Kreativitas", "Sosial-Emosional & Fisik"],
    },
    Ibtidaiyyah: {
        "Tahun 1": ["Pendidikan Agama Islam", "Bahasa Indonesia", "Fiqih", "Aqidah", "Al-Qur’an", "Matematika", "Seni & keterampilan", "Olahraga", "Hafalan doa harian & surat pendek"],
        "Tahun 2": ["IPA", "IPS", "Bahasa Indonesia", "Matematika", "Aqidah", "Akhlak", "Fiqih", "Pendidikan Agama Islam", "Al-Quran", "Hafalan doa harian & surat pendek"],
        "Tahun 3": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Arab", "Matematika", "Pendidikan Agama Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan doa harian & surat pendek"],
        "Tahun 4": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Arab", "Matematika", "Pendidikan Agama Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan doa harian & surat pendek"],
        "Tahun 5": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Arab", "Matematika", "Pendidikan Agama Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan doa harian & surat pendek"],
        "Tahun 6": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Arab", "Matematika", "Pendidikan Agama Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan doa harian & surat pendek"]
    },
    Mutawasithoh: {
        "Tahun 1": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 2": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 3": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"]
    },
    LPBA: {
        "Tahun 1": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 2": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 3": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"]
    },
    Tsanawiyyah: {
        "Tahun 1": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 2": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 3": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"]
    },
    TN: {
        "Tahun 1": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 2": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"],
        "Tahun 3": ["IPA", "IPS", "Bahasa Indonesia", "Bahasa Inggris", "Bahasa Arab", "Nahwu", "Shorof", "Matematika", "Pendidikan Agama Islam", "Sejarah Kebudayaan Islam", "Aqidah", "Akhlak", "Fiqih", "Al-Quran", "Hafalan Al-Quran"]
    },
    Idad: {
        "Tahun 1": ["Aqidah", "Akhlak", "Nahwu", "Shorof"]
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('program-select');
    const display = document.getElementById('curriculum-display');

    select.addEventListener('change', (e) => {
        const program = e.target.value;
        const kurikulum = dataKurikulum[program];

        // Bersihkan konten lama
        display.innerHTML = "";

        if (kurikulum) {
            // Iterasi tiap tahun dalam program
            Object.keys(kurikulum).forEach((tahun, index) => {
                const card = document.createElement('div');
                card.className = 'year-card';
                // Beri delay animasi berbeda tiap card
                card.style.animationDelay = `${index * 0.1}s`;

                let subjectsHtml = kurikulum[tahun].map(s => `<li>${s}</li>`).join('');

                card.innerHTML = `
                    <h3><i class="fas fa-calendar-check"></i> ${tahun}</h3>
                    <ul class="subject-list">
                        ${subjectsHtml}
                    </ul>
                `;
                display.appendChild(card);
            });
        }
    });
});
