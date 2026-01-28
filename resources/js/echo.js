import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

// Pastikan window.Laravel sudah ada agar tidak error "undefined"
if (window.Laravel && window.Laravel.userId) {
    
    // 1. Channel Notifikasi Umum (Sesuai dengan Broadcast::channel('user.{userId}'))
    window.Echo.private(`user.${window.Laravel.userId}`)
        .listen('.NotificationCreated', (e) => {
            console.log("📩 New Notification:", e.notification);
            updateBadge("notif-badge");
        })
        .listen('.NotificationSent', (e) => { // Mendengarkan event NotificationSent kamu
            console.log("💌 Message Notification:", e);
            updateBadge("message-badge");
        });

    // Catatan: Tadi di Controller kamu broadcast ke channel 'notifications.' 
    // Tapi di channels.php kamu hanya punya 'user.{userId}'. 
    // Sebaiknya samakan semua ke 'user.{userId}' agar tidak perlu banyak auth request.
}

// Fungsi pembantu agar kode lebih bersih
function updateBadge(badgeId) {
    let badge = document.getElementById(badgeId);
    if (badge) {
        let count = parseInt(badge.innerText) || 0;
        badge.innerText = count + 1;
        badge.classList.remove('hidden'); // Munculkan jika tadinya sembunyi
    }
}