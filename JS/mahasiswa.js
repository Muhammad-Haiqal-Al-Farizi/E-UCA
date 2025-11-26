// JS/mahasiswa.js - JavaScript khusus untuk Mahasiswa

// Validasi kode kelas
function validateKodeKelas() {
    const kodeKelas = document.getElementById('kode_kelas').value.trim();
    
    if (kodeKelas === '') {
        alert('Masukkan kode kelas!');
        return false;
    }
    
    if (kodeKelas.length < 4) {
        alert('Kode kelas minimal 4 karakter!');
        return false;
    }
    
    return true;
}

// Preview file sebelum upload tugas
function previewPengumpulan(input) {
    const preview = document.getElementById('filePreview');
    const file = input.files[0];
    
    if (!file) {
        preview.style.display = 'none';
        return;
    }
    
    // Validasi ukuran file
    const maxSize = 5 * 1024 * 1024; // 5MB
    if (file.size > maxSize) {
        alert('Ukuran file maksimal 5MB!');
        input.value = '';
        preview.style.display = 'none';
        return;
    }
    
    // Validasi tipe file
    const allowedTypes = ['pdf', 'doc', 'docx', 'zip', 'rar', 'jpg', 'jpeg', 'png'];
    const fileExt = file.name.split('.').pop().toLowerCase();
    
    if (!allowedTypes.includes(fileExt)) {
        alert('Format file tidak diizinkan! Gunakan: PDF, DOC, DOCX, ZIP, RAR, JPG, PNG');
        input.value = '';
        preview.style.display = 'none';
        return;
    }
    
    // Tampilkan preview
    const fileSize = formatFileSize(file.size);
    const fileName = file.name;
    
    let icon = '📄';
    if (['pdf'].includes(fileExt)) icon = '📕';
    if (['doc', 'docx'].includes(fileExt)) icon = '📘';
    if (['zip', 'rar'].includes(fileExt)) icon = '📦';
    if (['jpg', 'jpeg', 'png'].includes(fileExt)) icon = '🖼️';
    
    preview.innerHTML = `
        <div style="padding: 1rem; border: 2px solid #4285f4; border-radius: 4px; background: #e8f0fe; margin-top: 1rem;">
            <p style="margin: 0;"><strong>${icon} ${fileName}</strong></p>
            <p style="margin: 0.5rem 0 0 0; color: #666;">Ukuran: ${fileSize}</p>
            <p style="margin: 0.5rem 0 0 0; color: #666;">Tipe: ${fileExt.toUpperCase()}</p>
        </div>
    `;
    preview.style.display = 'block';
}

// Validasi form pengumpulan tugas
function validatePengumpulanForm() {
    const file = document.getElementById('file_pengumpulan').files[0];
    
    if (!file) {
        alert('File tugas harus dipilih!');
        return false;
    }
    
    const maxSize = 5 * 1024 * 1024; // 5MB
    if (file.size > maxSize) {
        alert('Ukuran file maksimal 5MB!');
        return false;
    }
    
    // Konfirmasi sebelum submit
    return confirm('Apakah Anda yakin ingin mengumpulkan tugas ini?');
}

// Countdown untuk deadline tugas
function initTugasCountdown() {
    const countdowns = document.querySelectorAll('.tugas-countdown');
    
    countdowns.forEach(element => {
        const deadline = element.dataset.deadline;
        updateTugasCountdown(element, deadline);
        
        setInterval(() => {
            updateTugasCountdown(element, deadline);
        }, 1000);
    });
}

function updateTugasCountdown(element, deadline) {
    const now = new Date().getTime();
    const deadlineTime = new Date(deadline).getTime();
    const distance = deadlineTime - now;
    
    if (distance < 0) {
        element.innerHTML = '<span class="badge badge-danger">⚠ EXPIRED</span>';
        element.parentElement.style.backgroundColor = '#ffe6e6';
        return;
    }
    
    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
    let badgeClass = 'badge-success';
    let bgColor = '';
    
    if (days < 1) {
        badgeClass = 'badge-warning';
        bgColor = '#fff9e6';
    }
    if (hours < 6) {
        badgeClass = 'badge-danger';
        bgColor = '#ffe6e6';
    }
    
    element.innerHTML = `<span class="badge ${badgeClass}">⏰ ${days}h ${hours}j ${minutes}m ${seconds}d</span>`;
    
    if (bgColor && element.parentElement) {
        element.parentElement.style.backgroundColor = bgColor;
    }
}

// Filter tugas (semua/belum dikumpulkan/sudah dikumpulkan)
function filterTugasMahasiswa(status) {
    const tugasItems = document.querySelectorAll('.tugas-item');
    
    tugasItems.forEach(item => {
        if (status === 'all') {
            item.style.display = '';
        } else if (status === 'belum') {
            const sudahKumpul = item.dataset.sudahkumpul === '1';
            item.style.display = sudahKumpul ? 'none' : '';
        } else if (status === 'sudah') {
            const sudahKumpul = item.dataset.sudahkumpul === '1';
            item.style.display = sudahKumpul ? '' : 'none';
        }
    });
    
    // Update tombol filter
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.filter === status) {
            btn.classList.add('active');
        }
    });
}

// Download materi dengan tracking
function downloadMateri(materiId, materiUrl) {
    // Track download (bisa dikirim ke server)
    fetch(`track_download.php?id=${materiId}`, {
        method: 'POST'
    });
    
    // Open file
    window.open(materiUrl, '_blank');
}

// Notifikasi untuk tugas yang deadline-nya dekat
function checkDeadlineWarnings() {
    const tugasItems = document.querySelectorAll('.tugas-item');
    let warnings = [];
    
    tugasItems.forEach(item => {
        const sudahKumpul = item.dataset.sudahkumpul === '1';
        const deadline = item.dataset.deadline;
        
        if (!sudahKumpul && deadline) {
            const now = new Date().getTime();
            const deadlineTime = new Date(deadline).getTime();
            const distance = deadlineTime - now;
            const hours = Math.floor(distance / (1000 * 60 * 60));
            
            if (hours > 0 && hours <= 24) {
                const judul = item.querySelector('h3').textContent;
                warnings.push({
                    judul: judul,
                    hours: hours
                });
            }
        }
    });
    
    if (warnings.length > 0) {
        showDeadlineWarning(warnings);
    }
}

function showDeadlineWarning(warnings) {
    const warningDiv = document.createElement('div');
    warningDiv.className = 'alert alert-warning';
    warningDiv.style.position = 'fixed';
    warningDiv.style.top = '80px';
    warningDiv.style.right = '20px';
    warningDiv.style.zIndex = '9999';
    warningDiv.style.maxWidth = '400px';
    
    let warningText = '<strong>⚠️ Peringatan Deadline!</strong><br>';
    warnings.forEach(w => {
        warningText += `• ${w.judul} (${w.hours} jam lagi)<br>`;
    });
    
    warningDiv.innerHTML = warningText + '<button onclick="this.parentElement.remove()" style="margin-top: 0.5rem;" class="btn btn-secondary btn-sm">Tutup</button>';
    
    document.body.appendChild(warningDiv);
}

// Progress bar untuk upload
function initUploadProgress() {
    const form = document.querySelector('form[enctype="multipart/form-data"]');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        const fileInput = form.querySelector('input[type="file"]');
        if (!fileInput || !fileInput.files[0]) return;
        
        // Tampilkan progress bar
        const progressDiv = document.createElement('div');
        progressDiv.id = 'uploadProgress';
        progressDiv.style.marginTop = '1rem';
        progressDiv.innerHTML = `
            <div style="background: #e0e0e0; border-radius: 10px; overflow: hidden;">
                <div id="progressBar" style="width: 0%; height: 30px; background: #4285f4; transition: width 0.3s; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                    0%
                </div>
            </div>
            <p style="text-align: center; margin-top: 0.5rem; color: #666;">Mengupload file...</p>
        `;
        
        form.appendChild(progressDiv);
        
        // Simulate progress (karena tidak menggunakan AJAX)
        let progress = 0;
        const interval = setInterval(() => {
            progress += 10;
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('progressBar').textContent = progress + '%';
            
            if (progress >= 90) {
                clearInterval(interval);
            }
        }, 200);
    });
}

// Konfirmasi keluar dari kelas
function confirmLeaveClass(kelasId, namaKelas) {
    if (confirm(`Apakah Anda yakin ingin keluar dari kelas "${namaKelas}"?\n\nAnda harus bergabung lagi menggunakan kode kelas.`)) {
        window.location.href = `leave_class.php?id=${kelasId}`;
    }
}

// Search materi dan tugas
function searchContent(query) {
    query = query.toLowerCase();
    
    // Search materi
    const materiItems = document.querySelectorAll('.materi-item');
    materiItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(query) ? '' : 'none';
    });
    
    // Search tugas
    const tugasItems = document.querySelectorAll('.tugas-item');
    tugasItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(query) ? '' : 'none';
    });
}

// Initialize saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    // Init countdowns
    initTugasCountdown();
    
    // Check deadline warnings
    setTimeout(() => {
        checkDeadlineWarnings();
    }, 1000);
    
    // Init upload progress
    initUploadProgress();
    
    // Set fokus ke input kode kelas
    const kodeKelasInput = document.getElementById('kode_kelas');
    if (kodeKelasInput) {
        kodeKelasInput.focus();
    }
});