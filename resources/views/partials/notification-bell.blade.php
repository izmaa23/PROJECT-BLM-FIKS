{{-- ============================================================ --}}
{{-- NOTIFICATION BELL (Dropdown) --}}
{{-- ============================================================ --}}
<div class="notif-wrapper" id="notifWrapper">
    <button type="button" class="notif-btn" onclick="toggleNotifDropdown()" title="Notifikasi">
        <i class="fa-regular fa-bell"></i>
        <span class="notif-badge" id="notifBadge" style="{{ ($unreadNotifCount ?? 0) > 0 ? '' : 'display: none;' }}">
            {{ $unreadNotifCount ?? 0 }}
        </span>
    </button>

    <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-header">
            <span>Notifikasi</span>
            <button type="button" class="notif-mark-all" onclick="markAllRead()" title="Tandai semua dibaca">
                Tandai semua dibaca
            </button>
        </div>

        <div class="notif-body" id="notifBody">
            <div class="notif-loading">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <p>Memuat notifikasi...</p>
            </div>
        </div>

        <div class="notif-footer">
            <a href="{{ url('/notifications') }}">Lihat Semua Notifikasi</a>
        </div>
    </div>
</div>

<style>
    /* ============================================================ */
    /* FIX: Pastikan topbar & dropdown selalu di atas elemen lain   */
    /* ============================================================ */
    .topbar,
    .admin-top,
    .topbar-right,
    .topbar .search-wrapper,
    .topbar .profile {
        position: relative;
        z-index: 1000;
    }
    .notif-wrapper {
        position: relative;
        z-index: 1001;
    }
    .notif-dropdown {
        z-index: 9999 !important;
    }
    .main {
        /* Jangan timpa z-index, tapi pastikan context stacking oke */
        position: relative;
    }

    /* ============================================================ */
    /* NOTIF BUTTON                                                  */
    /* ============================================================ */
    .notif-btn {
        position: relative;
        width: 38px; height: 38px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        display: flex; align-items: center; justify-content: center;
        color: #c91c1c; font-size: 16px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .notif-btn:hover { background: #fef2f2; border-color: #fecaca; }

    .notif-badge {
        position: absolute;
        top: -4px; right: -4px;
        background: #c91c1c; color: #ffffff;
        font-size: 9px; font-weight: 700;
        padding: 2px 6px; border-radius: 10px;
        min-width: 18px; text-align: center;
        border: 2px solid #ffffff;
        animation: notifPulse 2s ease-in-out infinite;
    }
    @keyframes notifPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* ============================================================ */
    /* DROPDOWN                                                      */
    /* ============================================================ */
    .notif-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 360px;
        max-width: calc(100vw - 40px);
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 15px 40px -10px rgba(0, 0, 0, 0.15);
        display: none;
        overflow: hidden;
        animation: notifSlideDown 0.2s ease-out;
    }
    .notif-dropdown.active { display: block; }
    @keyframes notifSlideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .notif-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
    }
    .notif-mark-all {
        background: none; border: none;
        font-size: 11px;
        color: #c91c1c;
        font-weight: 600;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        padding: 4px 8px;
        border-radius: 4px;
        transition: background 0.2s;
    }
    .notif-mark-all:hover { background: #fef2f2; }

    .notif-body {
        max-height: 380px;
        overflow-y: auto;
    }

    .notif-loading {
        padding: 40px 20px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }
    .notif-loading i { font-size: 24px; margin-bottom: 8px; display: block; }

    .notif-empty {
        padding: 40px 20px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }
    .notif-empty i { font-size: 32px; opacity: 0.3; display: block; margin-bottom: 10px; }

    /* Item */
    .notif-item {
        display: flex;
        gap: 12px;
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background 0.15s;
        text-decoration: none;
        color: inherit;
    }
    .notif-item:hover { background: #f8fafc; }
    .notif-item.unread { background: #fef9f9; }
    .notif-item.unread:hover { background: #fef2f2; }

    .notif-icon {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .notif-icon-info    { background: #dbeafe; color: #2563eb; }
    .notif-icon-success { background: #d1fae5; color: #059669; }
    .notif-icon-warning { background: #fef3c7; color: #d97706; }
    .notif-icon-danger  { background: #fee2e2; color: #dc2626; }

    .notif-content { flex: 1; min-width: 0; }
    .notif-title {
        font-size: 12.5px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .notif-message {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .notif-time {
        font-size: 10.5px;
        color: #94a3b8;
        margin-top: 4px;
    }
    .notif-dot {
        width: 8px; height: 8px;
        background: #c91c1c;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 6px;
    }

    .notif-footer {
        padding: 12px 16px;
        text-align: center;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .notif-footer a {
        font-size: 12.5px;
        color: #c91c1c;
        font-weight: 600;
        text-decoration: none;
    }
    .notif-footer a:hover { text-decoration: underline; }

    @media (max-width: 500px) {
        .notif-dropdown { width: 300px; }
    }
</style>

<script>
    // ==========================================
    // TOGGLE DROPDOWN
    // ==========================================
    function toggleNotifDropdown() {
        const dropdown = document.getElementById('notifDropdown');
        const isOpen = dropdown.classList.contains('active');

        if (isOpen) {
            dropdown.classList.remove('active');
        } else {
            dropdown.classList.add('active');
            loadNotifications();
        }
    }

    // Klik di luar → tutup dropdown
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('notifWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            document.getElementById('notifDropdown')?.classList.remove('active');
        }
    });

    // ==========================================
    // LOAD NOTIFIKASI (AJAX)
    // ==========================================
    function loadNotifications() {
        const body = document.getElementById('notifBody');
        body.innerHTML = `
            <div class="notif-loading">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <p>Memuat notifikasi...</p>
            </div>
        `;

        fetch('{{ url("/notifications/dropdown") }}', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            updateBadge(data.unread_count);
            renderNotifications(data.notifications);
        })
        .catch(err => {
            body.innerHTML = `<div class="notif-empty">
                <i class="fa-solid fa-circle-exclamation"></i>
                <p>Gagal memuat notifikasi</p>
            </div>`;
        });
    }

    // ==========================================
    // RENDER LIST
    // ==========================================
    function renderNotifications(list) {
        const body = document.getElementById('notifBody');

        if (!list || list.length === 0) {
            body.innerHTML = `<div class="notif-empty">
                <i class="fa-regular fa-bell-slash"></i>
                <p>Belum ada notifikasi</p>
            </div>`;
            return;
        }

        let html = '';
        list.forEach(n => {
            const iconClass = 'notif-icon-' + (n.type || 'info');
            const iconName = n.icon || 'fa-bell';
            const readClass = n.is_read ? '' : 'unread';
            const dotHtml = n.is_read ? '' : '<span class="notif-dot"></span>';

            html += `
                <a href="{{ url('/notifications') }}/${n.id}/read" class="notif-item ${readClass}">
                    <div class="notif-icon ${iconClass}">
                        <i class="fa-solid ${iconName}"></i>
                    </div>
                    <div class="notif-content">
                        <div class="notif-title">${escapeHtmlNotif(n.title)}</div>
                        <div class="notif-message">${escapeHtmlNotif(n.message)}</div>
                        <div class="notif-time">${timeAgo(n.created_at)}</div>
                    </div>
                    ${dotHtml}
                </a>
            `;
        });

        body.innerHTML = html;
    }

    // ==========================================
    // UPDATE BADGE
    // ==========================================
    function updateBadge(count) {
        const badge = document.getElementById('notifBadge');
        if (!badge) return;
        if (count > 0) {
            badge.innerText = count > 99 ? '99+' : count;
            badge.style.display = '';
        } else {
            badge.style.display = 'none';
        }
    }

    // ==========================================
    // TANDAI SEMUA DIBACA
    // ==========================================
    function markAllRead() {
        fetch('{{ url("/notifications/mark-all-read") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(() => {
            updateBadge(0);
            loadNotifications();
        })
        .catch(() => alert('Gagal menandai semua notifikasi.'));
    }

    // ==========================================
    // HELPERS
    // ==========================================
    function escapeHtmlNotif(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function timeAgo(dateString) {
        const now = new Date();
        const then = new Date(dateString);
        const seconds = Math.floor((now - then) / 1000);

        if (seconds < 60) return 'Baru saja';
        if (seconds < 3600) return Math.floor(seconds / 60) + ' menit lalu';
        if (seconds < 86400) return Math.floor(seconds / 3600) + ' jam lalu';
        if (seconds < 604800) return Math.floor(seconds / 86400) + ' hari lalu';
        return then.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }
</script>