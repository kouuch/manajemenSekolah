/**
 * Modal Components - View, Edit, Delete Confirmation
 */

// Global modal data storage
let currentEditData = null;
let currentDeleteCallback = null;

/**
 * Open View Detail Modal
 * @param {Object} data - Key-value pairs to display
 * @param {string} title - Modal title
 * @param {Object} options - Optional: { foto: url, initials: 'AB', color: '#hex' }
 */
function openViewModal(data, title = 'Detail', options = {}) {
    const { foto, initials, color } = options;

    let avatarHtml = '';
    if (foto || initials) {
        const bgColor = color || 'linear-gradient(135deg, var(--primary), var(--secondary))';
        if (foto) {
            avatarHtml = `
                <div style="text-align: center; margin-bottom: 20px;">
                    <img src="${foto}" alt="Foto" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--border);">
                </div>
            `;
        } else if (initials) {
            avatarHtml = `
                <div style="text-align: center; margin-bottom: 20px;">
                    <div class="user-avatar" style="width: 80px; height: 80px; font-size: 28px; margin: 0 auto; background: ${bgColor};">
                        ${initials}
                    </div>
                </div>
            `;
        }
    }

    let html = `
        <div class="modal-overlay active" id="modalView">
            <div class="modal" style="max-width: 500px;">
                <div class="modal-header">
                    <h3 class="modal-title">
                        <i data-lucide="eye" width="20" height="20" style="margin-right: 8px;"></i>
                        ${title}
                    </h3>
                    <button class="modal-close" onclick="closeModal('modalView')">
                        <i data-lucide="x" width="20" height="20"></i>
                    </button>
                </div>
                <div class="modal-body">
                    ${avatarHtml}
                    <div class="view-detail-content">
    `;

    // Build detail rows
    for (const [key, value] of Object.entries(data)) {
        if (key === 'id' || key === 'foto') continue;
        const label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        html += `
            <div class="detail-row">
                <div class="detail-label">${label}</div>
                <div class="detail-value">${value || '-'}</div>
            </div>
        `;
    }

    html += `
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalView')">Tutup</button>
                </div>
            </div>
        </div>
    `;

    // Remove existing modal if any
    document.getElementById('modalView')?.remove();

    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', html);
    document.body.style.overflow = 'hidden';

    // Initialize icons
    lucide.createIcons();
}

/**
 * Open Delete Confirmation Modal
 */
function openDeleteModal(itemName, callback) {
    currentDeleteCallback = callback;

    const html = `
        <div class="modal-overlay active" id="modalDelete">
            <div class="modal" style="max-width: 400px;">
                <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
                    <h3 class="modal-title" style="color: var(--danger);">
                        <i data-lucide="alert-triangle" width="20" height="20" style="margin-right: 8px;"></i>
                        Konfirmasi Hapus
                    </h3>
                    <button class="modal-close" onclick="closeModal('modalDelete')">
                        <i data-lucide="x" width="20" height="20"></i>
                    </button>
                </div>
                <div class="modal-body" style="text-align: center; padding-top: 10px;">
                    <div style="width: 64px; height: 64px; background: var(--danger-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                        <i data-lucide="trash-2" width="32" height="32" style="color: var(--danger);"></i>
                    </div>
                    <p style="margin-bottom: 8px;">Apakah Anda yakin ingin menghapus:</p>
                    <p style="font-weight: 600; font-size: 16px;">"${itemName}"</p>
                    <p class="text-muted text-sm" style="margin-top: 12px;">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer" style="justify-content: center; border-top: none;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalDelete')">
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i data-lucide="trash-2" width="18" height="18"></i>
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    `;

    document.getElementById('modalDelete')?.remove();
    document.body.insertAdjacentHTML('beforeend', html);
    document.body.style.overflow = 'hidden';
    lucide.createIcons();
}

/**
 * Confirm Delete Action
 */
function confirmDelete() {
    if (currentDeleteCallback) {
        currentDeleteCallback();
    }
    closeModal('modalDelete');
    showToast('Data berhasil dihapus!', 'success');
}

/**
 * Open Edit Modal (for forms with pre-filled data)
 */
function openEditModal(formId, data, title = 'Edit Data') {
    currentEditData = data;

    // Find the form and pre-fill it
    const modal = document.getElementById(formId);
    if (!modal) return;

    const form = modal.querySelector('form');
    if (form) {
        // Pre-fill form fields
        for (const [key, value] of Object.entries(data)) {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) {
                // Skip file inputs - their value cannot be set programmatically
                if (input.type === 'file') continue;

                if (input.type === 'checkbox' || input.type === 'radio') {
                    input.checked = value === input.value || value === true || value === 1 || value === '1';
                } else {
                    input.value = value ?? '';
                }
            }
        }

        // Add hidden ID field if not exists
        let idInput = form.querySelector('[name="id"]');
        if (!idInput) {
            idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            form.appendChild(idInput);
        }
        idInput.value = data.id;
    }

    // Update modal title
    const modalTitle = modal.querySelector('.modal-title');
    if (modalTitle) {
        modalTitle.innerHTML = `<i data-lucide="edit" width="20" height="20" style="margin-right: 8px;"></i>${title}`;
    }

    openModal(formId);
    lucide.createIcons();
}

/**
 * Reset form to add mode
 */
function resetFormToAddMode(formId, title = 'Tambah Data') {
    const modal = document.getElementById(formId);
    if (!modal) return;

    const form = modal.querySelector('form');
    if (form) {
        form.reset();
        const idInput = form.querySelector('[name="id"]');
        if (idInput) idInput.value = '';
    }

    const modalTitle = modal.querySelector('.modal-title');
    if (modalTitle) {
        modalTitle.innerHTML = `<i data-lucide="plus" width="20" height="20" style="margin-right: 8px;"></i>${title}`;
    }

    openModal(formId);
    lucide.createIcons();
}

/**
 * Export to CSV
 */
function exportToCSV(tableId, filename = 'export') {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cols = row.querySelectorAll('th, td');
        const rowData = [];

        cols.forEach((col, index) => {
            // Skip checkbox and action columns
            if (index === 0 || index === cols.length - 1) return;

            // Skip foto column if it has avatar
            if (col.querySelector('.user-avatar')) {
                rowData.push('');
                return;
            }

            let text = col.innerText.trim().replace(/"/g, '""');
            rowData.push(`"${text}"`);
        });

        if (rowData.length > 0) {
            csv.push(rowData.join(','));
        }
    });

    // Create download
    const csvContent = '\ufeff' + csv.join('\n'); // BOM for Excel UTF-8
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `${filename}_${new Date().toISOString().split('T')[0]}.csv`;
    link.click();

    showToast('Export berhasil! File CSV telah diunduh.', 'success');
}

/**
 * Export to PDF (using print)
 */
function exportToPDF(tableId, title = 'Laporan Data') {
    const table = document.getElementById(tableId);
    if (!table) return;

    // Clone table for printing
    const printTable = table.cloneNode(true);

    // Remove checkbox and action columns
    printTable.querySelectorAll('tr').forEach(row => {
        const cells = row.querySelectorAll('th, td');
        if (cells.length > 0) {
            cells[0].remove(); // checkbox
            cells[cells.length - 1]?.remove(); // actions
        }
    });

    // Create print window
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>${title}</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                h1 { font-size: 18px; margin-bottom: 10px; }
                p { font-size: 12px; color: #666; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; font-size: 12px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background: #f5f5f5; font-weight: bold; }
                .user-avatar { display: none; }
                @media print {
                    body { padding: 0; }
                }
            </style>
        </head>
        <body>
            <h1>${title}</h1>
            <p>Tanggal: ${new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</p>
            ${printTable.outerHTML}
        </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.print();

    showToast('Silakan simpan sebagai PDF dari dialog print.', 'info');
}

// Add CSS for detail view
const detailStyles = document.createElement('style');
detailStyles.textContent = `
    .view-detail-content {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .detail-row {
        display: flex;
        padding: 12px;
        background: var(--bg-main);
        border-radius: 8px;
    }
    
    .detail-label {
        width: 140px;
        font-size: 13px;
        color: var(--text-secondary);
        flex-shrink: 0;
    }
    
    .detail-value {
        flex: 1;
        font-weight: 500;
    }
    
    .export-dropdown {
        position: relative;
        display: inline-block;
    }
    
    .export-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-lg);
        min-width: 160px;
        z-index: 100;
        display: none;
        margin-top: 4px;
    }
    
    .export-menu.show {
        display: block;
    }
    
    .export-menu-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        font-size: 14px;
        color: var(--text-primary);
        cursor: pointer;
        transition: background 0.15s;
    }
    
    .export-menu-item:hover {
        background: var(--bg-main);
    }
    
    .export-menu-item:first-child {
        border-radius: var(--radius-md) var(--radius-md) 0 0;
    }
    
    .export-menu-item:last-child {
        border-radius: 0 0 var(--radius-md) var(--radius-md);
    }
`;
document.head.appendChild(detailStyles);

// Close export dropdown when clicking outside
document.addEventListener('click', function (e) {
    if (!e.target.closest('.export-dropdown')) {
        document.querySelectorAll('.export-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

function toggleExportMenu(btn) {
    const menu = btn.nextElementSibling;
    menu.classList.toggle('show');
}
