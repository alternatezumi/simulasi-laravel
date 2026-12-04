/**
 * Core Layout Script (Navbar & Sidebar Dinamis)
 * Proyek: Sistem Informasi Parkir Tertib Kota Pekanbaru
 */

document.addEventListener('DOMContentLoaded', function () {
    const appWrapper = document.getElementById('appWrapper');
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    const sidebarCloseMobile = document.getElementById('sidebarCloseMobile');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const userDropdownBtn = document.getElementById('userDropdownBtn');
    const userDropdownMenu = document.getElementById('userDropdownMenu');
    const quickSearchInput = document.getElementById('globalQuickSearch');

    const STORAGE_KEY = 'pku_sidebar_collapsed';
    const isMobile = () => window.innerWidth <= 900;

    // Pulihkan state sidebar desktop dari localStorage
    if (!isMobile() && localStorage.getItem(STORAGE_KEY) === 'true' && appWrapper) {
        appWrapper.classList.add('sidebar-collapsed');
    }

    function toggleSidebar() {
        if (!appWrapper) return;
        if (isMobile()) {
            appWrapper.classList.toggle('sidebar-open');
        } else {
            appWrapper.classList.toggle('sidebar-collapsed');
            localStorage.setItem(STORAGE_KEY, appWrapper.classList.contains('sidebar-collapsed'));
        }
        // Trigger resize agar peta Leaflet menyesuaikan lebar kontainer
        setTimeout(() => window.dispatchEvent(new Event('resize')), 250);
    }

    function closeMobileSidebar() {
        if (appWrapper) {
            appWrapper.classList.remove('sidebar-open');
        }
    }

    if (sidebarToggleBtn) {
        sidebarToggleBtn.addEventListener('click', toggleSidebar);
    }

    if (sidebarCloseMobile) {
        sidebarCloseMobile.addEventListener('click', closeMobileSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeMobileSidebar);
    }

    // Dropdown user di navbar
    if (userDropdownBtn && userDropdownMenu) {
        userDropdownBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = userDropdownMenu.classList.toggle('show');
            userDropdownBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function () {
            userDropdownMenu.classList.remove('show');
            userDropdownBtn.setAttribute('aria-expanded', 'false');
        });
    }

    // Shortcut keyboard '/' untuk fokus pencarian cepat
    document.addEventListener('keydown', function (e) {
        if (e.key === '/' && quickSearchInput && document.activeElement !== quickSearchInput) {
            const tag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
            if (tag !== 'input' && tag !== 'textarea' && tag !== 'select') {
                e.preventDefault();
                quickSearchInput.focus();
            }
        }
        if (e.key === 'Escape') {
            closeMobileSidebar();
            if (userDropdownMenu) userDropdownMenu.classList.remove('show');
        }
    });
});