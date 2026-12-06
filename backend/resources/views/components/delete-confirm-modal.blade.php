
<!-- REUSABLE & UNIFIED CONFIRMATION MODAL ALIVARE -->
<div class="alivare-confirm-modal"
     id="alivareConfirmModal"
     role="dialog"
     aria-modal="true"
     aria-hidden="true">

    <div class="alivare-confirm-modal-content">

        <div class="alivare-confirm-icon-wrapper" id="alivareIconStage" aria-hidden="true">

            <!-- Animated Trash Icon -->
            <svg id="alivareModalIconTrash"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <g class="trash-lid">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                </g>

                <g class="trash-bin">
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
                    <line x1="10" y1="11" x2="10" y2="17"/>
                    <line x1="14" y1="11" x2="14" y2="17"/>
                </g>
            </svg>

            <!-- Logout Icon -->
            <svg id="alivareModalIconLogout"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 style="display:none;">

                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>

        </div>

        <h3 class="alivare-confirm-title" id="alivareModalTitle">
            Konfirmasi
        </h3>

        <p class="alivare-confirm-desc" id="alivareModalDesc">
            Apakah Anda yakin ingin melanjutkan tindakan ini?
        </p>

        <form id="alivareConfirmForm" method="POST" action="">
            @csrf

            <input type="hidden"
                   name="_method"
                   id="alivareModalMethod"
                   value="POST">

            <div class="alivare-confirm-actions">

                <button type="button"
                        class="btn btn-cancel"
                        onclick="closeConfirmModal()">
                    Batal
                </button>

                <button type="submit"
                        class="btn btn-confirm-danger"
                        id="alivareModalSubmitBtn">
                    Ya, Lanjutkan
                </button>

            </div>
        </form>

    </div>
</div>

<style>
/* =========================================
   ALIVARE CONFIRM MODAL
   POP-IN / POP-OUT SYSTEM
========================================= */

.alivare-confirm-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);

    opacity: 0;
    visibility: hidden;
    pointer-events: none;

    transition:
        opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1),
        visibility 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}

.alivare-confirm-modal.active {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

/* MODAL BOX */

.alivare-confirm-modal-content {
    width: 100%;
    max-width: 420px;

    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;

    padding: 0;
    overflow: hidden;
    text-align: center;

    box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.22);

    opacity: 0;
    transform: scale(0.88) translateY(16px);

    transition:
        transform 0.28s cubic-bezier(0.16, 1, 0.3, 1),
        opacity 0.24s cubic-bezier(0.16, 1, 0.3, 1);

    will-change: transform, opacity;
}

.alivare-confirm-modal.active .alivare-confirm-modal-content {
    opacity: 1;
    transform: scale(1) translateY(0);
}

/* ICON STAGE */

.alivare-confirm-icon-wrapper {
    width: 60px;
    height: 60px;

    margin: 28px auto 16px;

    display: grid;
    place-items: center;

    border-radius: 50%;

    background: #fef2f2;
    border: 1.5px solid #fee2e2;

    color: #ef4444;
    will-change: transform, opacity;
}

.alivare-confirm-icon-wrapper svg {
    width: 26px;
    height: 26px;
    overflow: visible;
    transform-origin: center center;
    will-change: transform, opacity;
}

/* TRASH ANIMATION — diselaraskan dengan Manajemen Teknisi */
.alivare-confirm-icon-wrapper .trash-lid {
    transform-box: fill-box;
    transform-origin: 15% 85%;
    will-change: transform;
}

.alivare-confirm-icon-wrapper .trash-bin {
    transform-box: fill-box;
    transform-origin: 50% 25%;
    will-change: transform;
}

.alivare-confirm-icon-wrapper.is-animating {
    animation: alivareDeleteBadgePop 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.06s both;
}

.alivare-confirm-icon-wrapper.is-animating svg {
    animation: alivareDeleteSvgPop 0.48s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.1s both;
}

.alivare-confirm-icon-wrapper.is-animating .trash-lid {
    animation: alivareDeleteLidSwing 0.90s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
}

.alivare-confirm-icon-wrapper.is-animating .trash-bin {
    animation: alivareDeleteBinSway 0.90s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
}

@keyframes alivareDeleteBadgePop {
    0% { transform: scale(0.35) rotate(-12deg); opacity: 0; }
    100% { transform: scale(1) rotate(0deg); opacity: 1; }
}

@keyframes alivareDeleteSvgPop {
    0% { transform: scale(0.5) rotate(-10deg); opacity: 0; }
    100% { transform: scale(1) rotate(0deg); opacity: 1; }
}

@keyframes alivareDeleteLidSwing {
    0% { transform: translateY(0) rotate(0deg); }
    40% { transform: translateY(-3.5px) rotate(-18deg); }
    75% { transform: translateY(-0.5px) rotate(4deg); }
    100% { transform: translateY(0) rotate(0deg); }
}

@keyframes alivareDeleteBinSway {
    0% { transform: rotate(0deg); }
    40% { transform: rotate(5deg); }
    75% { transform: rotate(-3deg); }
    100% { transform: rotate(0deg); }
}

/* LOGOUT ICON ANIMATION */

.alivare-confirm-icon-wrapper.logout-mode {
    background: #eff6ff;
    border-color: #dbeafe;
    color: #2563eb;
}

/* TEXT */

.alivare-confirm-title {
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 24px 8px;
}

.alivare-confirm-desc {
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.55;
    margin: 0 24px 22px;
}

/* BUTTONS */

.alivare-confirm-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    padding: 0 24px 24px;
}

.alivare-confirm-actions .btn {
    flex: 1;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 11px 14px;

    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;

    cursor: pointer;

    transition:
        background 0.2s ease,
        border-color 0.2s ease,
        transform 0.2s ease;
}

.alivare-confirm-actions .btn:active {
    transform: scale(0.97);
}

.alivare-confirm-actions .btn-cancel {
    background: #ffffff;
    color: #1e293b;
    border: 1px solid #e2e8f0;
}

.alivare-confirm-actions .btn-cancel:hover {
    background: #f1f5f9;
}

.alivare-confirm-actions .btn-confirm-danger {
    background: #ef4444;
    color: #ffffff;
    border: 1px solid #ef4444;
}

.alivare-confirm-actions .btn-confirm-danger:hover {
    background: #dc2626;
    border-color: #dc2626;
}

/* RESPONSIVE */

@media (max-width: 480px) {
    .alivare-confirm-modal {
        padding: 16px;
    }

    .alivare-confirm-modal-content {
        max-width: 420px;
    }

    .alivare-confirm-icon-wrapper {
        margin-top: 24px;
    }

    .alivare-confirm-actions {
        gap: 9px;
        padding-left: 20px;
        padding-right: 20px;
    }

    .alivare-confirm-actions .btn {
        padding: 11px 10px;
    }
}

/* Animasi modal ALIVARE tetap aktif meskipun sistem memakai prefers-reduced-motion. */
</style>

<script>
(function () {
    const modal = document.getElementById('alivareConfirmModal');
    const form = document.getElementById('alivareConfirmForm');

    if (!modal || !form) return;

    const title = document.getElementById('alivareModalTitle');
    const desc = document.getElementById('alivareModalDesc');
    const submitBtn = document.getElementById('alivareModalSubmitBtn');

    const iconTrash = document.getElementById('alivareModalIconTrash');
    const iconLogout = document.getElementById('alivareModalIconLogout');
    const iconStage = document.getElementById('alivareIconStage');

    const method = document.getElementById('alivareModalMethod');

    let closeTimer = null;
    let iconTimer = null;

    function showModal() {
        clearTimeout(closeTimer);
        clearTimeout(iconTimer);

        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');

        if (iconStage) {
            iconStage.classList.remove('is-animating');
            void iconStage.offsetWidth;

            if (iconTrash && iconTrash.style.display !== 'none') {
                requestAnimationFrame(function () {
                    if (!modal.classList.contains('active')) return;
                    iconStage.classList.add('is-animating');

                    iconTimer = setTimeout(function () {
                        iconStage.classList.remove('is-animating');
                    }, 1250);
                });
            }
        }
    }

    window.openDeleteModal = function (actionUrl, itemName = '', itemType = '') {
        form.action = actionUrl;
        method.value = 'DELETE';

        if (iconTrash) iconTrash.style.display = 'block';
        if (iconLogout) iconLogout.style.display = 'none';

        if (iconStage) iconStage.classList.remove('logout-mode');

        const type = String(itemType || 'Data').trim();
        const name = String(itemName || '').trim();

        title.textContent = `Hapus ${type}?`;

        if (name) {
            desc.textContent =
                `Apakah Anda yakin ingin menghapus ${type} "${name}"? Data yang sudah dihapus tidak dapat dikembalikan.`;
        } else {
            desc.textContent =
                `Apakah Anda yakin ingin menghapus ${type.toLowerCase()} ini? Data yang sudah dihapus tidak dapat dikembalikan.`;
        }

        submitBtn.textContent = 'Ya, Hapus';

        showModal();
    };

    window.openLogoutModal = function (logoutUrl = "{{ route('logout') }}") {
        form.action = logoutUrl;
        method.value = 'POST';

        if (iconTrash) iconTrash.style.display = 'none';
        if (iconLogout) iconLogout.style.display = 'block';

        if (iconStage) iconStage.classList.add('logout-mode');

        title.textContent = 'Keluar dari Akun?';
        desc.textContent =
            'Apakah Anda yakin ingin keluar dari akun ALIVARE?';

        submitBtn.textContent = 'Ya, Keluar';

        showModal();
    };

    window.closeConfirmModal = function () {
        if (!modal || !modal.classList.contains('active')) return;

        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');

        clearTimeout(closeTimer);

        // Tunggu animasi pop-out dan fade-out selesai
        closeTimer = setTimeout(function () {
            if (!modal.classList.contains('active')) {
                modal.setAttribute('aria-hidden', 'true');
            }
        }, 300);
    };

    window.closeDeleteModal = function () {
        window.closeConfirmModal();
    };

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            window.closeConfirmModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            modal.classList.contains('active')
        ) {
            window.closeConfirmModal();
        }
    });
})();
</script>
