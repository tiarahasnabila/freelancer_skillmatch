import { format } from "date-fns";

document.addEventListener('alpine:init', () => {
    Alpine.data('chatBox', (config) => ({ // Inisialisasi komponen chat menggunakan Alpine.js
        authUserId: config.authUserId,
        chatId: config.chatId,
        messages: config.initialMessages,
        newContent: "",
        otherUser: config.otherUser,

        init() { // Fungsi inisialisasi saat komponen dimuat
            // Seragamkan status awal
            this.messages = this.messages.map((message) => ({
                ...message,
                status: message.read_at ? "read" : "sent",
            }));

            this.scrollToBottom();

            // MENGAKTIFKAN LISTENER
            if (window.Echo) {
                window.Echo.private(`chat.${this.chatId}`) // Subscribe ke channel private untuk realtime chat
                    .listen('.MessageSent', (e) => { // Mendengarkan event pesan masuk
                        console.log("🔥 SINYAL MASUK:", e);

                        // Cek apakah pesan dari orang lain (biar gak double)
                        if (parseInt(e.sender_id) !== parseInt(this.authUserId)) {
                            // Cek apakah ID sudah ada (mencegah duplikasi data)
                            if (!this.messages.find(m => m.id === e.id)) {
                                this.messages.push({
                                    id: e.id,
                                    sender_id: e.sender_id,
                                    content: e.content,
                                    created_at: e.created_at,
                                    status: 'received'
                                });
                                this.scrollToBottom();
                            }
                        }
                    });
            } else {
                console.error("❌ Echo tidak ditemukan. Pastikan app.js sudah benar.");
            }
        },

        sendMessage() { // Mengirim pesan baru
            if (this.newContent.trim() === "") return;

            const tempId = Date.now();
            const messageToSend = this.newContent;

            // 1. Optimistic Update (Tampil duluan)
            this.messages.push({ // Update UI secara optimistik (tanpa menunggu server)
                id: tempId,
                id: tempId,
                sender_id: this.authUserId,
                content: messageToSend,
                created_at: new Date().toISOString(),
                status: "sending",
            });

            this.newContent = "";
            this.scrollToBottom();

            // 2. Kirim ke Backend
            fetch(`/chat/${this.chatId}/messages`, { // Mengirim pesan ke server via API
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ content: messageToSend }),
            })
                .then(res => res.json())
                .then(data => {
                    // Update pesan sementara jadi pesan permanen dari DB
                    const index = this.messages.findIndex(m => m.id === tempId);
                    if (index > -1 && data.success) {
                        this.messages[index].id = data.message.id;
                        this.messages[index].status = "sent";
                        this.messages[index].created_at = data.message.created_at;
                    }
                })
                .catch(err => {
                    console.error("Gagal kirim:", err);
                    const index = this.messages.findIndex(m => m.id === tempId);
                    if (index > -1) this.messages[index].status = "failed";
                });
        },

        scrollToBottom() { // Scroll otomatis ke bawah container pesan
            this.$nextTick(() => {
                const container = this.$refs.messagesContainer;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        },

        formatTime(timestamp) { // Format waktu pesan menggunakan date-fns
            try {
                return format(new Date(timestamp), "HH:mm");
            } catch (e) {
                return "--:--";
            }
        }
    }));
});