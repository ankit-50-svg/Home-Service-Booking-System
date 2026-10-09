/* ============================================
   RENTDIGITAL - ADMIN DASHBOARD JAVASCRIPT
   ============================================ */

document.addEventListener('DOMContentLoaded', function() {

    // ============================================
    // SIDEBAR TOGGLE (MOBILE)
    // ============================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');

    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            adminSidebar.classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            if (window.innerWidth < 992 && 
                adminSidebar.classList.contains('show') &&
                !adminSidebar.contains(e.target) &&
                !sidebarToggle.contains(e.target)) {
                adminSidebar.classList.remove('show');
            }
        });
    }

    // ============================================
    // ACTIVE MENU HIGHLIGHTING
    // ============================================
    const currentPath = window.location.pathname;
    document.querySelectorAll('.admin-sidebar .nav-link').forEach(link => {
        if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    // ============================================
    // STAT COUNTER ANIMATION
    // ============================================
    const statNumbers = document.querySelectorAll('.stat-card h4');

    const animateCounter = (element, target, duration = 2000) => {
        const increment = target / (duration / 16);
        let current = 0;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = formatNumber(Math.floor(target));
                clearInterval(timer);
            } else {
                element.textContent = formatNumber(Math.floor(current));
            }
        }, 16);
    };

    const formatNumber = (num) => {
        if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
        if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
        return num.toLocaleString();
    };

    const statObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.dataset.value) || 0;
                if (target > 0) {
                    animateCounter(entry.target, target);
                    statObserver.unobserve(entry.target);
                }
            }
        });
    }, { threshold: 0.5 });

    statNumbers.forEach(stat => statObserver.observe(stat));

    // ============================================
    // CONFIRMATION DIALOGS
    // ============================================
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Are you sure?';
            if (!confirm(message)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });

    // ============================================
    // IMAGE PREVIEW ON UPLOAD
    // ============================================
    const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');

    imageInputs.forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.dataset.preview;
            const preview = document.getElementById(previewId);

            if (preview && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // ============================================
    // CHART.JS DEFAULTS
    // ============================================
    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#6c757d';
        Chart.defaults.scale.grid.color = '#f0f0f0';
        Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(26, 26, 46, 0.9)';
        Chart.defaults.plugins.tooltip.padding = 12;
        Chart.defaults.plugins.tooltip.cornerRadius = 8;
    }

});

// ============================================
// GLOBAL ADMIN FUNCTIONS
// ============================================

function showAdminAlert(message, type = 'success') {
    const container = document.querySelector('.admin-content');
    if (!container) return;

    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;

    container.insertBefore(alert, container.firstChild);

    setTimeout(() => {
        alert.classList.remove('show');
        setTimeout(() => alert.remove(), 300);
    }, 5000);
}

function deleteItem(url, itemName) {
    if (!confirm(`Delete this ${itemName}? This cannot be undone.`)) return;

    fetch(url, { method: 'DELETE' })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showAdminAlert(data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAdminAlert(data.message, 'danger');
            }
        })
        .catch(() => showAdminAlert('Failed to delete', 'danger'));
}

function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}