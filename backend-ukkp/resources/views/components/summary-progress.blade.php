<div class="summary-progress" x-data="summaryProgress({{ $khotbahId }})" x-init="init()">
    <!-- Summary Button -->
    <button 
        type="button"
        class="btn btn-primary btn-lg"
        @click="startSummary()"
        :disabled="isLoading || isDone"
        x-show="!isDone"
    >
        <i class="fas fa-magic" x-show="!isLoading"></i>
        <span x-show="!isLoading"> Buat Ringkasan</span>
        <span x-show="isLoading">
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Sedang Merangkum...
        </span>
    </button>

    <!-- Loading Overlay -->
    <div class="summary-loading-overlay" x-show="isLoading" style="display: none;">
        <div class="loading-card">
            <div class="spinner-border text-primary mb-4" role="status" style="width: 60px; height: 60px;">
                <span class="visually-hidden">Loading...</span>
            </div>
            
            <h5 class="mb-3" x-text="statusText">Sedang merangkum...</h5>
            <p class="text-muted mb-4">Harap tunggu. Gemini sedang menganalisis naskah khotbah dengan cermat.</p>
            
            <!-- Progress Bar -->
            <div class="progress mb-3" style="height: 8px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                     role="progressbar" 
                     :style="{ width: progressPercent + '%' }"
                     :aria-valuenow="progressPercent" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                </div>
            </div>
            
            <!-- Progress Percentage -->
            <small class="text-muted" x-text="progressPercent + '%'">0%</small>
        </div>
    </div>

    <!-- Success Summary Display -->
    <div class="summary-result" x-show="isDone && !hasError" style="display: none;">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <strong>Ringkasan Selesai!</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <div class="summary-content">
            <h5><i class="fas fa-file-alt"></i> Ringkasan:</h5>
            <p style="white-space: pre-wrap; font-family: Georgia, serif; line-height: 1.8; color: #333;" x-text="summary"></p>
            
            <div class="mt-4 pt-3 border-top">
                <button 
                    type="button"
                    class="btn btn-outline-secondary btn-sm"
                    @click="resetSummary()"
                >
                    <i class="fas fa-sync-alt"></i> Buat Ulang
                </button>
            </div>
        </div>
    </div>

    <!-- Error Summary Display -->
    <div class="summary-error" x-show="isDone && hasError" style="display: none;">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Ringkasan Gagal:</strong> <span x-text="errorMessage"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <button 
            type="button"
            class="btn btn-outline-primary btn-sm"
            @click="resetSummary()"
        >
            <i class="fas fa-redo"></i> Coba Lagi
        </button>
    </div>
</div>

<style>
.summary-progress {
    margin: 1rem 0;
}

.summary-loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease-in-out;
}

.loading-card {
    background: white;
    padding: 2.5rem;
    border-radius: 0.75rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    max-width: 450px;
    width: 90%;
    text-align: center;
}

.spinner-border {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.summary-result,
.summary-error {
    margin-top: 1.5rem;
    animation: slideIn 0.4s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.summary-content {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.5rem;
    margin-top: 1rem;
    border-left: 4px solid #28a745;
}

.summary-content h5 {
    color: #155724;
    margin-bottom: 1rem;
    font-weight: 600;
}

.summary-content p {
    margin: 0;
    line-height: 1.8;
    color: #495057;
}

.progress {
    height: 8px;
    border-radius: 4px;
    background-color: #e9ecef;
}

.progress-bar {
    background-color: #0d6efd;
    border-radius: 4px;
}

.btn-lg {
    padding: 0.75rem 2rem;
    font-size: 1rem;
    font-weight: 500;
}

@media (max-width: 576px) {
    .loading-card {
        padding: 1.5rem;
    }
    
    .summary-content {
        padding: 1rem;
    }
    
    .btn-lg {
        width: 100%;
    }
}
</style>

<script>
function summaryProgress(khotbahId) {
    return {
        khotbahId,
        isLoading: false,
        isDone: false,
        hasError: false,
        progressPercent: 0,
        statusText: 'Sedang merangkum... mohon tunggu',
        summary: '',
        errorMessage: '',
        progressInterval: null,
        pollingInterval: null,

        init() {
            // Check if summary already exists
            this.checkSummaryStatus();
        },

        async startSummary() {
            if (this.isLoading || this.isDone) return;

            this.isLoading = true;
            this.progressPercent = 0;
            this.hasError = false;

            // Animate progress bar from 0 to 85%
            this.progressInterval = setInterval(() => {
                if (this.progressPercent < 85) {
                    this.progressPercent += Math.random() * 12;
                    if (this.progressPercent > 85) this.progressPercent = 85;
                }
            }, 1200);

            try {
                // Send POST request to trigger job
                const response = await fetch(`/admin/khotbah/${this.khotbahId}/summarize`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                // Start polling for completion
                this.pollingInterval = setInterval(() => {
                    this.checkSummaryStatus();
                }, 3000);

                console.log('Summary job dispatched successfully');
            } catch (error) {
                console.error('Error starting summary:', error);
                clearInterval(this.progressInterval);
                this.isLoading = false;
                this.hasError = true;
                this.errorMessage = error.message || 'Terjadi kesalahan saat memulai ringkasan';
                this.isDone = true;
            }
        },

        async checkSummaryStatus() {
            try {
                const response = await fetch(`/api/khotbah/${this.khotbahId}/status`);
                const data = await response.json();

                if (data.status === 'success') {
                    const { summary_status, summary, has_summary } = data.data;

                    if (summary_status === 'done' && has_summary) {
                        // Summary is complete!
                        this.completeSummary(summary);
                    } else if (summary_status === 'processing') {
                        this.statusText = 'Sedang merangkum... mohon tunggu';
                    } else if (summary_status === 'pending') {
                        this.statusText = 'Menunggu antrian...';
                    }
                }
            } catch (error) {
                console.error('Error checking status:', error);
            }
        },

        completeSummary(summaryText) {
            clearInterval(this.progressInterval);
            clearInterval(this.pollingInterval);

            // Jump progress to 100%
            this.progressPercent = 100;
            this.statusText = 'Ringkasan selesai!';

            // Store summary
            this.summary = summaryText;
            this.hasError = false;

            // Mark as done
            setTimeout(() => {
                this.isDone = true;
                this.isLoading = false;

                // Auto-scroll to results
                setTimeout(() => {
                    document.querySelector('.summary-result')?.scrollIntoView({ 
                        behavior: 'smooth' 
                    });
                }, 500);
            }, 1500);
        },

        resetSummary() {
            this.isLoading = false;
            this.isDone = false;
            this.hasError = false;
            this.progressPercent = 0;
            this.summary = '';
            this.errorMessage = '';
            if (this.progressInterval) clearInterval(this.progressInterval);
            if (this.pollingInterval) clearInterval(this.pollingInterval);
        },
    };
}
</script>
