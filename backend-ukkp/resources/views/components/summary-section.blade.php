{{-- Summary Progress & Button Component --}}
{{-- Untuk Blade: resources/views/admin/khotbah/process.blade.php --}}

<!-- SUMMARY SECTION -->
<div class="card mt-4">
    <div class="card-header bg-info">
        <h5 class="mb-0">
            <i class="fas fa-lightbulb"></i> Buat Ringkasan Otomatis
        </h5>
    </div>
    <div class="card-body">
        <!-- Tombol Buat Ringkasan -->
        <div class="mb-3">
            <button id="btn-summary" class="btn btn-success btn-lg" 
                    @if(!$khotbah->transkrip) disabled @endif>
                <i class="fas fa-magic"></i> Buat Ringkasan
            </button>
            
            @if(!$khotbah->transkrip)
                <small class="text-muted d-block mt-2">
                    💡 Tombol akan aktif setelah transkrip selesai diproses.
                </small>
            @endif
        </div>

        <!-- Progress Bar Ringkasan -->
        <div id="summary-progress" class="d-none">
            <div class="alert alert-info" role="alert">
                <div class="d-flex align-items-center">
                    <div class="spinner-border spinner-border-sm text-info me-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div>
                        <strong>Sedang membuat ringkasan...</strong>
                        <p class="mb-0 small text-muted" id="summary-status">Mengirim ke AI untuk analisis</p>
                    </div>
                </div>
            </div>
            <div class="progress" style="height: 25px;">
                <div id="summary-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" 
                     role="progressbar" style="width: 0%">
                    <span class="progress-text">0%</span>
                </div>
            </div>
            <small class="text-muted d-block mt-2">
                Estimasi waktu: 1-3 menit tergantung panjang transkrip
            </small>
        </div>

        <!-- Hasil Ringkasan -->
        <div id="summary-result" class="d-none mt-3">
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle"></i> Ringkasan berhasil dibuat!
            </div>
            <textarea id="summary-textarea" class="form-control" rows="10" readonly></textarea>
            <button id="btn-copy-summary" class="btn btn-secondary btn-sm mt-2">
                <i class="fas fa-copy"></i> Salin Ringkasan
            </button>
            <button id="btn-save-summary" class="btn btn-primary btn-sm mt-2">
                <i class="fas fa-save"></i> Simpan ke Database
            </button>
        </div>

        <!-- Error Message -->
        <div id="summary-error" class="d-none mt-3">
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle"></i> 
                <span id="error-message">Gagal membuat ringkasan. Silakan coba lagi.</span>
            </div>
            <button id="btn-retry-summary" class="btn btn-warning btn-sm">
                <i class="fas fa-redo"></i> Coba Lagi
            </button>
        </div>

        <!-- Info Box -->
        <div class="alert alert-light mt-4" role="alert">
            <h6 class="alert-heading">
                <i class="fas fa-info-circle"></i> Informasi
            </h6>
            <ul class="mb-0 small">
                <li>Ringkasan dibuat secara otomatis menggunakan AI (Gemini)</li>
                <li>Hasil ringkasan dapat diedit atau disimpan ke database</li>
                <li>Proses bisa memakan waktu 1-3 menit tergantung panjang transkrip</li>
                <li>Pastikan koneksi internet stabil selama proses berlangsung</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const khotbahId = {{ $khotbah->id }};
    const hasTranskrip = {{ $khotbah->transkrip ? 'true' : 'false' }};
    
    const btnSummary = document.getElementById('btn-summary');
    const progressContainer = document.getElementById('summary-progress');
    const progressBar = document.getElementById('summary-progress-bar');
    const statusText = document.getElementById('summary-status');
    const resultContainer = document.getElementById('summary-result');
    const summaryTextarea = document.getElementById('summary-textarea');
    const errorContainer = document.getElementById('summary-error');
    const errorMessage = document.getElementById('error-message');
    
    // Enable button jika transkrip ada
    if (hasTranskrip && btnSummary.hasAttribute('disabled')) {
        btnSummary.removeAttribute('disabled');
    }
    
    // Fake progress simulation
    let simulatedProgress = 0;
    let progressInterval;
    
    function startFakeProgress() {
        simulatedProgress = 0;
        progressInterval = setInterval(() => {
            // Start slow, then faster
            if (simulatedProgress < 30) {
                simulatedProgress += Math.random() * 10;
            } else if (simulatedProgress < 70) {
                simulatedProgress += Math.random() * 5;
            } else {
                simulatedProgress += Math.random() * 3;
            }
            
            if (simulatedProgress >= 85) {
                simulatedProgress = 85; // Hold at 85% until complete
            }
            
            updateProgressBar(Math.floor(simulatedProgress));
        }, 1000);
    }
    
    function updateProgressBar(percentage) {
        progressBar.style.width = percentage + '%';
        progressBar.querySelector('.progress-text').textContent = percentage + '%';
    }
    
    function updateStatus(message) {
        statusText.textContent = message;
    }
    
    // Tombol Buat Ringkasan
    btnSummary.addEventListener('click', async function() {
        // Disable button
        btnSummary.disabled = true;
        
        // Hide previous results
        resultContainer.classList.add('d-none');
        errorContainer.classList.add('d-none');
        
        // Show progress
        progressContainer.classList.remove('d-none');
        updateProgressBar(0);
        updateStatus('Mengirim ke AI untuk analisis...');
        
        // Start fake progress
        startFakeProgress();
        
        try {
            const response = await fetch(`/admin/khotbah/${khotbahId}/summarize`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            
            // Clear interval
            clearInterval(progressInterval);
            
            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.message || 'Gagal membuat ringkasan');
            }
            
            const data = await response.json();
            
            // Set progress to 100%
            updateProgressBar(100);
            updateStatus('Ringkasan berhasil dibuat!');
            
            // Wait a moment then show result
            setTimeout(() => {
                progressContainer.classList.add('d-none');
                resultContainer.classList.remove('d-none');
                summaryTextarea.value = data.summary;
            }, 500);
            
        } catch (error) {
            clearInterval(progressInterval);
            console.error('Summary error:', error);
            
            progressContainer.classList.add('d-none');
            errorContainer.classList.remove('d-none');
            errorMessage.textContent = error.message || 'Terjadi kesalahan saat membuat ringkasan';
        } finally {
            btnSummary.disabled = false;
        }
    });
    
    // Tombol Coba Lagi
    document.getElementById('btn-retry-summary')?.addEventListener('click', function() {
        btnSummary.click();
    });
    
    // Tombol Salin Ringkasan
    document.getElementById('btn-copy-summary')?.addEventListener('click', function() {
        summaryTextarea.select();
        document.execCommand('copy');
        
        // Show toast
        const btn = this;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Disalin!';
        setTimeout(() => {
            btn.innerHTML = originalText;
        }, 2000);
    });
    
    // Tombol Simpan Ringkasan
    document.getElementById('btn-save-summary')?.addEventListener('click', async function() {
        const btn = this;
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        
        try {
            const response = await fetch(`/admin/khotbah/${khotbahId}/save-summary`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    summary: summaryTextarea.value
                })
            });
            
            if (!response.ok) {
                throw new Error('Gagal menyimpan ringkasan');
            }
            
            btn.innerHTML = '<i class="fas fa-check"></i> Tersimpan!';
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }, 2000);
            
        } catch (error) {
            console.error('Save error:', error);
            alert('Gagal menyimpan ringkasan: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
});
</script>

<style>
#summary-progress-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
}

.progress-text {
    font-size: 12px;
}

#summary-textarea {
    border: 1px solid #dee2e6;
    background-color: #f8f9fa;
    color: #495057;
    font-family: 'Courier New', monospace;
    font-size: 14px;
    line-height: 1.6;
    padding: 15px;
}

#summary-textarea:focus {
    background-color: #fff;
    border-color: #80bdff;
    color: #495057;
}

.btn-lg {
    font-size: 16px;
    padding: 12px 24px;
}
</style>
