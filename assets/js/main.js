/**
 * main.js - SMP Muhammadiyah 1 Tuban
 * Berisi seluruh interaksi front-end: loading screen, navbar, dark mode,
 * back to top, smooth scroll, galeri filter, dan validasi form dasar.
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ================= LOADING SCREEN ================= */
    const loading = document.getElementById('loading-screen');
    window.addEventListener('load', function () {
        setTimeout(() => { if (loading) loading.classList.add('hide'); }, 400);
    });

    /* ================= AOS INIT ================= */
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 800, once: true, offset: 80, easing: 'ease-out-cubic' });
    }

    /* ================= NAVBAR SCROLL EFFECT ================= */
    const navbar = document.querySelector('.navbar-sekolah');
    function toggleNavbarShadow() {
        if (!navbar) return;
        if (window.scrollY > 40) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    }
    window.addEventListener('scroll', toggleNavbarShadow);
    toggleNavbarShadow();

    /* ================= ACTIVE NAV LINK ================= */
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.navbar-sekolah .nav-link').forEach(link => {
        const href = link.getAttribute('href') || '';
        if (href.includes(currentPage) && currentPage !== '') link.classList.add('active');
    });

    /* ================= DARK MODE ================= */
    const darkToggle = document.getElementById('darkModeToggle');
    const htmlEl = document.documentElement;
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        htmlEl.setAttribute('data-theme', 'dark');
        if (darkToggle) darkToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
    }
    if (darkToggle) {
        darkToggle.addEventListener('click', function () {
            const isDark = htmlEl.getAttribute('data-theme') === 'dark';
            if (isDark) {
                htmlEl.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                darkToggle.innerHTML = '<i class="fa-solid fa-moon"></i>';
            } else {
                htmlEl.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                darkToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
            }
        });
    }

    /* ================= BACK TO TOP ================= */
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', function () {
            backToTop.style.display = window.scrollY > 400 ? 'flex' : 'none';
        });
        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    /* ================= SMOOTH SCROLL ANCHOR ================= */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId.length > 1) {
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    /* ================= GALERI FILTER ================= */
    const filterBtns = document.querySelectorAll('.galeri-filter [data-filter]');
    const galeriItems = document.querySelectorAll('.galeri-item');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('btn-hijau-active'));
            filterBtns.forEach(b => b.classList.replace('btn-success', 'btn-outline-success'));
            this.classList.replace('btn-outline-success', 'btn-success');
            const filter = this.getAttribute('data-filter');
            galeriItems.forEach(item => {
                const cat = item.getAttribute('data-category');
                item.parentElement.style.display = (filter === 'all' || filter === cat) ? '' : 'none';
            });
        });
    });

    /* ================= BOOTSTRAP FORM VALIDATION ================= */
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    /* ================= FILE INPUT PREVIEW NAME ================= */
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function () {
            const label = document.querySelector(`label[for="${this.id}"] .file-name`);
            if (label && this.files.length > 0) label.textContent = this.files[0].name;
        });
    });

    /* ================= PPDB STEP FORM (jika ada di halaman) ================= */
    const stepForm = document.getElementById('formPPDB');
    if (stepForm) {
        const steps = stepForm.querySelectorAll('.form-step');
        const indicators = document.querySelectorAll('.step-indicator .step');
        let current = 0;
        function showStep(i) {
            steps.forEach((s, idx) => s.style.display = idx === i ? 'block' : 'none');
            indicators.forEach((el, idx) => el.classList.toggle('active', idx <= i));
        }
        document.querySelectorAll('.btn-next-step').forEach(btn => {
            btn.addEventListener('click', () => {
                const inputs = steps[current].querySelectorAll('input[required], select[required]');
                let valid = true;
                inputs.forEach(inp => { if (!inp.checkValidity()) { inp.reportValidity(); valid = false; } });
                if (!valid) return;
                if (current < steps.length - 1) { current++; showStep(current); window.scrollTo({top: stepForm.offsetTop - 120, behavior:'smooth'}); }
            });
        });
        document.querySelectorAll('.btn-prev-step').forEach(btn => {
            btn.addEventListener('click', () => { if (current > 0) { current--; showStep(current); } });
        });
        showStep(current);
    }
});
