// assets/js/app.js

// Tema oscuro/claro
(function() {
    const themeToggle = document.querySelector('.theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    }
})();

// Función para mostrar notificaciones
function showToast(message, type = 'success', duration = 3000) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed bottom-0 end-0 m-3`;
    toast.style.zIndex = '9999';
    toast.innerHTML = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), duration);
}

// Función para confirmar acciones
function confirmar(message, type = 'warning') {
    return confirm(message);
}

// Sidebar toggle para admin
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('mainSidebar');
    const adminMain = document.querySelector('.admin-main');

    if (sidebarToggle && sidebar && adminMain) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            adminMain.classList.toggle('collapsed');
        });
    }
});

// Búsqueda en tablas
function initTableSearch(searchInputId, tableId, columns) {
    const searchInput = document.getElementById(searchInputId);
    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
        const term = this.value.toLowerCase();
        const rows = document.querySelectorAll(`#${tableId} tbody tr`);
        
        rows.forEach(row => {
            let matches = false;
            columns.forEach(col => {
                const cell = row.cells[col];
                if (cell && cell.innerText.toLowerCase().includes(term)) {
                    matches = true;
                }
            });
            row.style.display = matches ? '' : 'none';
        });
    });
}

// Cargar imágenes con preview
function previewImages(input, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    container.innerHTML = '';
    const files = Array.from(input.files);
    
    files.forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'img-preview-item';
            div.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">`;
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}