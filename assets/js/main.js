// SGM Construction - Main JS

document.addEventListener('DOMContentLoaded', function () {

    // ---- Mobile Navigation ----
    const hamburger = document.getElementById('hamburger') || document.querySelector('.hamburger');
    const navMenu   = document.getElementById('navMenu')   || document.querySelector('.navbar-menu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function () {
            navMenu.classList.toggle('open');
            const spans = hamburger.querySelectorAll('span');
            const isOpen = navMenu.classList.contains('open');
            spans[0].style.transform  = isOpen ? 'rotate(45deg) translate(5px, 5px)' : '';
            spans[1].style.opacity    = isOpen ? '0' : '';
            spans[2].style.transform  = isOpen ? 'rotate(-45deg) translate(5px, -5px)' : '';
        });

        document.addEventListener('click', function (e) {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('open');
                hamburger.querySelectorAll('span').forEach(s => {
                    s.style.transform = '';
                    s.style.opacity   = '';
                });
            }
        });
    }

    // ---- Navbar Scroll Effect ----
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.style.background = window.scrollY > 50
                ? 'rgba(6,14,9,1)'
                : 'rgba(6,14,9,0.97)';
        });
    }

    // ---- Active Nav Link (only adds, never removes, preserves icons) ----
    // Only auto-detect if no active class is already set in the HTML
    const alreadyActive = document.querySelector('.navbar-menu a.active');
    if (!alreadyActive) {
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        document.querySelectorAll('.navbar-menu a').forEach(link => {
            const href = link.getAttribute('href') || '';
            if (href === currentPage || (currentPage !== '' && href.includes(currentPage))) {
                link.classList.add('active');
            }
        });
    }

    // ---- Admin Sidebar Toggle (Mobile) ----
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    // ---- Confirm Delete (link-based) ----
    document.querySelectorAll('a.btn-icon.btn-delete, a[onclick*="confirm"]').forEach(link => {
        // Already handled inline via onclick, skip double binding
    });

    // ---- Auto-dismiss alerts ----
    document.querySelectorAll('.alert, .flash-alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s, transform 0.5s';
            alert.style.opacity    = '0';
            alert.style.transform  = 'translateY(-6px)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

});
