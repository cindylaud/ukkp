{{-- AUTH REQUIRED MODAL --}}
<div class="modal fade" id="authRequiredModal" tabindex="-1" aria-labelledby="authRequiredModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%); border: none; padding: 1.5rem;">
                <h5 class="modal-title fw-bold" id="authRequiredModalLabel" style="color: #2D3436;">
                    <i class="bi bi-lock-fill me-2"></i>Login untuk melanjutkan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 2rem;">
                <div class="text-center mb-3">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, rgba(255, 217, 61, 0.2) 0%, rgba(255, 160, 122, 0.2) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                        <i class="bi bi-person-circle" style="font-size: 2.5rem; color: #FFA07A;"></i>
                    </div>
                    <p class="mb-0" style="color: #6B7280; line-height: 1.6;">
                        Untuk <strong>menyukai</strong>, <strong>berkomentar</strong>, <strong>melaporkan</strong>, atau <strong>menulis kesaksian</strong>, silakan login atau buat akun terlebih dahulu.
                    </p>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e9ecef; padding: 1.5rem; gap: 0.75rem; justify-content: center;">
                <a href="{{ route('login') }}" class="btn btn-auth-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </a>
                <a href="{{ route('register') }}" class="btn btn-auth-register">
                    <i class="bi bi-person-plus-fill me-2"></i>Daftar
                </a>
                <button type="button" class="btn btn-auth-cancel" data-bs-dismiss="modal">
                    Nanti saja
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-auth-login {
        background: linear-gradient(135deg, #FFD93D 0%, #FFA07A 100%);
        border: none;
        color: #2D3436;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        transition: all 0.3s;
        box-shadow: 0 2px 8px rgba(255, 217, 61, 0.3);
    }

    .btn-auth-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 217, 61, 0.4);
        color: #2D3436;
    }

    .btn-auth-register {
        background: linear-gradient(135deg, #FF6B9D 0%, #4ECDC4 100%);
        border: none;
        color: #fff;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        transition: all 0.3s;
        box-shadow: 0 2px 8px rgba(255, 107, 157, 0.3);
    }

    .btn-auth-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 107, 157, 0.4);
        color: #fff;
    }

    .btn-auth-cancel {
        background: transparent;
        border: 2px solid #e9ecef;
        color: #6B7280;
        font-weight: 500;
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .btn-auth-cancel:hover {
        background: #F8F9FA;
        border-color: #d1d5db;
        color: #2D3436;
    }
</style>

<script>
(function() {
    'use strict';

    // Check if user is guest
    const isGuest = window.isGuest || document.body.classList.contains('is-guest');

    if (!isGuest) {
        return; // Don't intercept if user is authenticated
    }

    // Get the modal instance
    let authModal = null;
    
    // Initialize modal when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('authRequiredModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            authModal = new bootstrap.Modal(modalEl);
        }
    });

    // Event delegation for all clicks on document
    document.addEventListener('click', function(e) {
        // Find the closest element with data-auth-required attribute
        const target = e.target.closest('[data-auth-required]');
        
        if (target) {
            e.preventDefault();
            e.stopPropagation();
            
            // Show modal
            if (authModal) {
                authModal.show();
            } else {
                // Fallback if modal not initialized yet
                const modalEl = document.getElementById('authRequiredModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    authModal = new bootstrap.Modal(modalEl);
                    authModal.show();
                }
            }
            
            return false;
        }
    }, true); // Use capture phase to catch events early

    // Also handle form submissions
    document.addEventListener('submit', function(e) {
        const form = e.target.closest('[data-auth-required]');
        
        if (form) {
            e.preventDefault();
            e.stopPropagation();
            
            if (authModal) {
                authModal.show();
            }
            
            return false;
        }
    }, true);
})();
</script>
