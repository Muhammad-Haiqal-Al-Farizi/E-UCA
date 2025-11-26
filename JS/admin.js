// /JS/admin.js
// Semua fungsi admin dalam 1 file

// -------------------- Utilities --------------------
function $(sel){return document.querySelector(sel)}
function $$ (sel){return Array.from(document.querySelectorAll(sel))}

// -------------------- Sidebar toggle --------------------
document.addEventListener('DOMContentLoaded', function(){
    const toggle = document.getElementById('toggleSidebar');
    const sidebar = document.querySelector('.sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('show'));
    }

    // inisialisasi chart + stat values
    initStatsAndChart();
});

// -------------------- Form validation --------------------
function validateUserForm(){
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    const email = document.getElementById('email').value.trim();

    if(username.length < 4){
        alert('Username minimal 4 karakter!');
        document.getElementById('username').focus();
        return false;
    }
    if(password.length < 6){
        alert('Password minimal 6 karakter!');
        document.getElementById('password').focus();
        return false;
    }
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email)){
        alert('Format email tidak valid!');
        document.getElementById('email').focus();
        return false;
    }
    return true;
}

// -------------------- Table helpers (kelola_user) --------------------
function toggleStatus(userId) {
    if (confirm('Apakah Anda yakin ingin mengubah status user ini?')) {
        window.location.href = `toggle_status.php?id=${userId}`;
    }
}

function filterByRole(role) {
    const table = document.getElementById('userTable');
    if(!table) return;
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const roleCell = rows[i].getElementsByTagName('td')[4];
        if (role === 'all') {
            rows[i].style.display = '';
        } else {
            if (roleCell && roleCell.textContent.toLowerCase().includes(role.toLowerCase())) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}

function exportToCSV(tableId='userTable') {
    const table = document.getElementById(tableId);
    if(!table) { alert('Tabel tidak ditemukan'); return; }

    let csv = [];
    const headerCells = table.querySelectorAll('thead th');
    const headers = [];
    headerCells.forEach(cell => headers.push(cell.textContent.trim()));
    csv.push(headers.join(','));

    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        if (row.style.display === 'none') return;
        const rowData = [];
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if(index < cells.length - 1) {
                rowData.push('"' + cell.textContent.trim().replace(/"/g,'""') + '"');
            }
        });
        csv.push(rowData.join(','));
    });

    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'data_user_' + new Date().getTime() + '.csv';
    a.click();
}

// Bulk delete
let selectedUsers = [];
function toggleSelectUser(userId, checkbox) {
    if(checkbox.checked) selectedUsers.push(userId);
    else selectedUsers = selectedUsers.filter(id => id !== userId);
    updateBulkDeleteButton();
}
function selectAllUsers(checkbox) {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    selectedUsers = [];
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
        if(checkbox.checked) selectedUsers.push(cb.value);
    });
    updateBulkDeleteButton();
}
function updateBulkDeleteButton() {
    const btn = document.getElementById('bulkDeleteBtn');
    if(!btn) return;
    if(selectedUsers.length > 0){
        btn.style.display = 'inline-block';
        btn.textContent = `Hapus ${selectedUsers.length} User`;
    } else btn.style.display = 'none';
}
function bulkDeleteUsers() {
    if(selectedUsers.length === 0){ alert('Pilih user yang akan dihapus!'); return; }
    if(confirm(`Hapus ${selectedUsers.length} user yang dipilih?`)){
        window.location.href = `bulk_delete.php?ids=${selectedUsers.join(',')}`;
    }
}

// -------------------- Sorting & Search --------------------
function sortTable(tableId, columnIndex) {
    const table = document.getElementById(tableId);
    if(!table) return;
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const isAscending = table.dataset.sortOrder === 'asc';
    table.dataset.sortOrder = isAscending ? 'desc' : 'asc';

    rows.sort((a,b) => {
        const aValue = (a.cells[columnIndex]?.textContent || '').trim();
        const bValue = (b.cells[columnIndex]?.textContent || '').trim();
        return isAscending ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
    });
    rows.forEach(r => tbody.appendChild(r));
}

let searchTimeout;
function liveSearch(inputId, tableId){
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(()=> searchTable(inputId, tableId), 250);
}
function searchTable(inputId, tableId){
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if(!input || !table) return;
    const q = input.value.trim().toLowerCase();
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const txt = row.textContent.toLowerCase();
        row.style.display = txt.includes(q) ? '' : 'none';
    });
}

// -------------------- Charts & initial stats --------------------
function initStatsAndChart(){
    try {
        // Make sure stat numbers already populated by PHP; fallback read from dataset
        const totalUsersEl = document.getElementById('totalUsers');
        const totalClassesEl = document.getElementById('totalClasses');
        const totalSubmitsEl = document.getElementById('totalSubmits');

        // Chart: read dataset from canvas
        const userCanvas = document.getElementById('userChart');
        if(userCanvas && typeof Chart !== 'undefined'){
            const admin = parseInt(userCanvas.dataset.admin || 0);
            const dosen = parseInt(userCanvas.dataset.dosen || 0);
            const mahasiswa = parseInt(userCanvas.dataset.mahasiswa || 0);

            // update totalUsers if still placeholder
            if(totalUsersEl && (totalUsersEl.textContent.trim() === '--')) {
                totalUsersEl.textContent = (admin + dosen + mahasiswa);
            }
            if(totalClassesEl && totalClassesEl.textContent.trim() === '--') {
                // keep existing server value or 0
                totalClassesEl.textContent = totalClassesEl.textContent || '0';
            }
            if(totalSubmitsEl && totalSubmitsEl.textContent.trim() === '--') {
                totalSubmitsEl.textContent = totalSubmitsEl.textContent || '0';
            }

            const ctx = userCanvas.getContext('2d');
            // destroy existing chart instance if any (if using hot reload)
            if(window._userChart instanceof Chart) {
                window._userChart.destroy();
            }
            window._userChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Admin','Dosen','Mahasiswa'],
                    datasets: [{
                        data: [admin,dosen,mahasiswa],
                        backgroundColor: ['#1e8a4d','#66b37a','#dff6e9']
                    }]
                },
                options: {
                    responsive:true,
                    maintainAspectRatio: false,
                    plugins:{
                    legend:{
                        position:'bottom'
                        }
                    }
                }
            });
        }
    } catch (e){
        console.error('initStatsAndChart error', e);
    }
}

// expose functions globally for inline handlers
window.toggleStatus = toggleStatus;
window.filterByRole = filterByRole;
window.exportToCSV = exportToCSV;
window.toggleSelectUser = toggleSelectUser;
window.selectAllUsers = selectAllUsers;
window.bulkDeleteUsers = bulkDeleteUsers;
window.sortTable = sortTable;
window.liveSearch = liveSearch;
window.validateUserForm = validateUserForm;
