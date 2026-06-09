document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. GLOBAL: DARK MODE ---
    const toggleSwitch = document.querySelector('.theme-switch input[type="checkbox"]');
    if (toggleSwitch) {
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme) {
            document.body.setAttribute('data-theme', currentTheme);
            if (currentTheme === 'dark') toggleSwitch.checked = true;
        }
        toggleSwitch.addEventListener('change', (e) => {
            const theme = e.target.checked ? 'dark' : 'light';
            document.body.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
        });
    }
    
// --- 5. GLOBAL: HAMBURGER DROPDOWN & REDIRECT ---
window.closeSuccess = () => {
    window.location.href = 'index.php';
};

document.addEventListener('click', (e) => {
    const btn = document.getElementById('menuToggle');
    const menu = document.getElementById('dropdownMenu');
    if (!btn || !menu) return;

    if (btn.contains(e.target)) {
        menu.classList.toggle('active');
        btn.classList.toggle('active');
    } else if (!menu.contains(e.target)) {
        menu.classList.remove('active');
        btn.classList.remove('active');
    }
});

})