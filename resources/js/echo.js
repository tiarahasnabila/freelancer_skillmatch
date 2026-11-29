import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher = Pusher;

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
               || (window.Laravel && window.Laravel.csrfToken) || '';

const wsHost = window.location.hostname || import.meta.env.VITE_REVERB_HOST || '127.0.0.1';
const wsPort = import.meta.env.VITE_REVERB_PORT ?? 8080;
const wsScheme = import.meta.env.VITE_REVERB_SCHEME ?? 'http';

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: wsHost,
    wsPort: wsPort,
    wssPort: wsPort,
    forceTLS: wsScheme === 'https',
    enabledTransports: ['ws', 'wss'],
    authEndpoint: '/broadcasting/auth',
    auth: {
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    }
});

// Pastikan window.Laravel sudah ada agar tidak error "undefined"
if (window.Laravel && window.Laravel.userId) {
    const userId = window.Laravel.userId;

    const handleNewNotification = (data) => {
        console.log("💌 Realtime Notification received:", data);
        const notif = data.notification || data;

        // 1. Tambah counter notifikasi di icon lonceng
        updateBadge("notif-badge");

        // Update pill counter di dropdown header jika ada
        const countPill = document.getElementById("notif-count-pill");
        if (countPill) {
            let count = parseInt(countPill.innerText) || 0;
            countPill.innerText = `${count + 1} baru`;
            countPill.style.display = '';
        }

        // 2. Jika tipe notifikasi pesan, tambah counter badge chat di sidebar
        if (notif.type === 'message' || data.type === 'message') {
            // Jika user sedang aktif membuka chat ini, tidak perlu naikkan chat-badge
            const isViewingThisChat = window.currentChatId && (
                (notif.link_url && notif.link_url.includes(`/chat/${window.currentChatId}`)) ||
                (data.link_url && data.link_url.includes(`/chat/${window.currentChatId}`))
            );

            if (!isViewingThisChat) {
                updateBadge("chat-badge");
                updateBadge("message-badge");
            }
        }

        // 3. Masukkan ke dropdown notifikasi secara dinamis
        prependNotificationItem(notif);
    };

    // Listen di channel user.{userId}
    window.Echo.private(`user.${userId}`)
        .listen('.NotificationCreated', handleNewNotification)
        .listen('NotificationCreated', handleNewNotification)
        .listen('.NotificationSent', handleNewNotification)
        .listen('NotificationSent', handleNewNotification);

    // Backup listen di channel notifications.{userId}
    window.Echo.private(`notifications.${userId}`)
        .listen('.NotificationSent', handleNewNotification)
        .listen('NotificationSent', handleNewNotification);
}

// Fungsi pembantu menambah / mengubah angka badge
function updateBadge(badgeId, increment = 1) {
    const badges = document.querySelectorAll(`#${badgeId}`);
    badges.forEach(badge => {
        let text = badge.innerText.replace('+', '').trim();
        let count = parseInt(text) || 0;
        let newCount = count + increment;
        if (newCount > 0) {
            badge.innerText = newCount > 99 ? '99+' : newCount;
            badge.style.display = 'inline-flex';
            badge.classList.remove('hidden');
        } else {
            badge.innerText = '0';
            badge.style.display = 'none';
        }
    });
}

function prependNotificationItem(notif) {
    const list = document.getElementById('notif-list');
    if (!list) return;

    // Hapus placeholder kosong jika ada
    const empty = document.getElementById('notif-empty');
    if (empty) empty.remove();

    const linkUrl = notif.link_url || notif.link || '#';
    const type = notif.type || 'default';
    const content = notif.content || 'Notifikasi baru';
    const time = notif.created_at || 'Baru saja';

    let tagText = 'Info';
    let tagClass = '';
    let iconName = 'material-symbols:notifications-outline';
    let iconClass = 'icon-default';

    if (type === 'message') {
        iconName = 'material-symbols:chat-bubble-outline';
        iconClass = 'icon-message';
        tagText = 'Pesan Baru';
        tagClass = 'tag-message';
    } else if (type === 'offer') {
        iconName = 'material-symbols:local-offer-outline';
        iconClass = 'icon-offer';
        tagText = 'Penawaran';
        tagClass = 'tag-offer';
    }

    const item = document.createElement('a');
    item.href = notif.id ? `/notifications/${notif.id}/read` : (linkUrl || '#');
    item.className = 'notif-item unread';
    if (notif.id) item.setAttribute('data-id', notif.id);

    const div = document.createElement('div');
    div.textContent = content;
    const safeContent = div.innerHTML;

    item.innerHTML = `
        <div class="notif-item-icon ${iconClass}">
            <iconify-icon icon="${iconName}"></iconify-icon>
        </div>
        <div class="notif-item-content">
            <div class="notif-item-header">
                <span class="notif-type-tag ${tagClass}">${tagText}</span>
                <span class="notif-time">${time}</span>
            </div>
            <p class="notif-text">${safeContent}</p>
        </div>
        <span class="notif-unread-dot" title="Belum dibaca"></span>
    `;

    list.insertBefore(item, list.firstChild);
}

window.updateBadge = updateBadge;