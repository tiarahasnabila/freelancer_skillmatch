{{-- 
    Halaman Utama Chat
    Antarmuka chat realtime antar user (client-freelancer) dengan daftar percakapan aktif.
--}}
@extends('layouts.app')

@section('title', 'Chat - SkillMatch')
@section('page-title', 'Chat')

@section('navigation')
    <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:dashboard"></iconify-icon>
        </div>
        <span class="nav-text">Dashboard</span>
    </a>

    <a href="{{ route(auth()->user()->role . '.chat') }}" class="nav-item active">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:chat"></iconify-icon>
        </div>
        <span class="nav-text">Chat</span>
        <span class="nav-badge">3</span>
    </a>

    {{-- Hide Order navigation for freelancers, only show for clients --}}
    @if(auth()->user()->role !== 'freelancer')
        <a href="{{ route(auth()->user()->role . '.order') }}" class="nav-item {{ request()->routeIs(auth()->user()->role . '.order*') ? 'active' : '' }}">
            <div class="nav-icon">
                <iconify-icon icon="material-symbols:list-alt"></iconify-icon>
            </div>
            <span class="nav-text">Orders</span>
        </a>
    @endif

    {{-- Only show Service navigation for freelancers --}}
    @if(auth()->user()->role === 'freelancer')
        <a href="{{ route('freelancer.services') }}" class="nav-item {{ request()->routeIs('freelancer.services*') ? 'active' : '' }}">
            <div class="nav-icon">
                <iconify-icon icon="material-symbols:work"></iconify-icon>
            </div>
            <span class="nav-text">Service</span>
        </a>
    @endif
@endsection

@push('styles')
<style>
:root {
    --chat-bg-primary: #f8fafc;
    --chat-bg-secondary: #ffffff;
    --chat-border: #e2e8f0;
    --chat-text-primary: #1a202c;
    --chat-text-secondary: #718096;
    --chat-text-muted: #a0aec0;
    --chat-sent-bg: #374557;
    --chat-received-bg: #ffffff;
    --chat-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    --chat-shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
    --chat-accent-green: #4CBC9A;
    --offer-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --offer-success: #10b981;
    --offer-warning: #f59e0b;
    --offer-danger: #ef4444;
}

.chat-container {
    display: flex;
    height: calc(100vh - var(--navbar-height));
    background: var(--chat-bg-primary);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--chat-shadow-lg);
    border: 1px solid var(--chat-border);
}

/* Chat Sidebar */
.chat-sidebar {
    width: 320px;
    background: var(--chat-bg-secondary);
    border-right: 1px solid var(--chat-border);
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}

.chat-sidebar-header {
    padding: 1.5rem 1.25rem 1rem 1.25rem;
    border-bottom: 1px solid var(--chat-border);
    background: var(--chat-bg-secondary);
}

.chat-sidebar-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--chat-text-primary);
    margin-bottom: 0.25rem;
}

.chat-sidebar-subtitle {
    font-size: 0.8rem;
    color: var(--chat-text-secondary);
}

.chat-list {
    flex: 1;
    overflow-y: auto;
    padding: 0.25rem 0;
}

.chat-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem 1.25rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    position: relative;
}

.chat-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #374557 0%, #4a5568 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 0 12px 12px 0;
}

.chat-item:hover::before {
    opacity: 0.03;
}

.chat-item.active::before {
    opacity: 0.08;
}

.chat-item:hover {
    background: rgba(55, 69, 87, 0.02);
}

.chat-item.active {
    background: rgba(55, 69, 87, 0.05);
    border-left-color: #374557;
}

.chat-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    border: 2px solid #e2e8f0;
    position: relative;
    z-index: 1;
}

.chat-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.chat-info {
    flex: 1;
    min-width: 0;
    position: relative;
    z-index: 1;
}

.chat-name {
    font-weight: 600;
    color: var(--chat-text-primary);
    margin-bottom: 0.25rem;
    font-size: 0.9rem;
}

.chat-preview {
    font-size: 0.8rem;
    color: var(--chat-text-secondary);
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.chat-skills {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.chat-skill-tag {
    background: linear-gradient(135deg, #e0f7ff 0%, #f0f9ff 100%);
    color: #0891b2;
    padding: 0.125rem 0.5rem;
    border-radius: 12px;
    font-size: 0.65rem;
    font-weight: 500;
    border: 1px solid #b3e5fc;
}

/* Chat Main Area */
.chat-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: var(--chat-bg-primary);
    min-width: 0;
}

.chat-header {
    padding: 1.25rem 1.75rem;
    border-bottom: 1px solid var(--chat-border);
    background: var(--chat-bg-secondary);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: var(--chat-shadow);
}

.chat-header-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--chat-border);
}

.chat-header-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.chat-header-info {
    flex: 1;
}

.chat-header-name {
    font-weight: 600;
    color: var(--chat-text-primary);
    font-size: 1rem;
    margin-bottom: 0.125rem;
}

.chat-header-status {
    font-size: 0.8rem;
    color: var(--chat-text-secondary);
}

.chat-header-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-create-offer {
    background: var(--offer-bg);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: var(--chat-shadow);
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.btn-create-offer:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

/* Chat Messages */
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1rem 1.75rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    background: var(--chat-bg-primary);
}

.message {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    max-width: 70%;
    animation: slideInMessage 0.3s ease-out;
}

@keyframes slideInMessage {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.message.sent {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.message.received {
    align-self: flex-start;
}

.message-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    border: 1px solid var(--chat-border);
}

.message-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.message-content {
    position: relative;
    padding: 0.75rem 1rem;
    border-radius: 16px;
    box-shadow: var(--chat-shadow);
    word-wrap: break-word;
    line-height: 1.4;
    font-size: 0.9rem;
    max-width: 100%;
}

.message.sent .message-content {
    background: var(--chat-sent-bg);
    color: white;
    border-bottom-right-radius: 8px;
}

.message.received .message-content {
    background: var(--chat-bg-secondary);
    color: var(--chat-text-primary);
    border: 1px solid var(--chat-border);
    border-bottom-left-radius: 8px;
}

/* Enhanced Offer Message Styles */
.offer-message {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    max-width: 85%;
    margin: 1.5rem 0;
    animation: slideInMessage 0.4s ease-out;
}

.offer-message.sent {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.offer-message.received {
    align-self: flex-start;
}

.offer-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    border: 2px solid var(--chat-border);
}

.offer-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.offer-card {
    background: white;
    border-radius: 18px;
    box-shadow: 0 12px 48px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    position: relative;
    min-width: 320px;
}

.offer-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 64px rgba(0, 0, 0, 0.2);
}

.offer-header {
    background: var(--offer-bg);
    color: white;
    padding: 1.25rem;
    position: relative;
    overflow: hidden;
}

.offer-header::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    transform: translate(50%, -50%);
}

.offer-title {
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    line-height: 1.3;
    position: relative;
    z-index: 1;
}

.offer-meta {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    font-size: 0.85rem;
    opacity: 0.95;
    position: relative;
    z-index: 1;
}

.offer-meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.offer-meta iconify-icon {
    font-size: 1.1rem;
    opacity: 0.8;
}

.offer-body {
    padding: 1.25rem;
}

.offer-description {
    color: var(--chat-text-secondary);
    line-height: 1.5;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.offer-price-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding: 0.75rem;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.offer-price {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--offer-success);
}

.offer-deadline {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--chat-text-secondary);
    font-size: 0.85rem;
}

.offer-status {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.375rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

.offer-status.pending {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fcd34d;
}

.offer-status.accepted {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #34d399;
}

.offer-status.rejected {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #f87171;
}

.offer-status.completed {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #60a5fa;
}

.offer-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 1rem;
}

.btn-offer {
    flex: 1;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-accept {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
}

.btn-accept:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
    color: white;
    text-decoration: none;
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
}

.btn-reject:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(239, 68, 68, 0.4);
    color: white;
    text-decoration: none;
}

.btn-details {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
    box-shadow: 0 4px 14px rgba(107, 114, 128, 0.3);
}

.btn-details:hover {
    background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(107, 114, 128, 0.4);
    color: white;
    text-decoration: none;
}

.offer-time {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.8);
    margin-top: 0.5rem;
    text-align: right;
}

.message-time {
    font-size: 0.7rem;
    margin-top: 0.25rem;
    text-align: right;
    opacity: 0.8;
}

.message.sent .message-time {
    color: rgba(255, 255, 255, 0.9);
}

.message.received .message-time {
    color: var(--chat-text-muted);
}

/* Chat Input */
.chat-input-container {
    padding: 1rem 1.75rem;
    border-top: 1px solid var(--chat-border);
    background: var(--chat-bg-secondary);
}

.chat-input-wrapper {
    display: flex;
    align-items: flex-end;
    gap: 0.75rem;
    background: var(--chat-bg-primary);
    border: 2px solid var(--chat-border);
    border-radius: 16px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    position: relative;
}

.chat-input-wrapper:focus-within {
    border-color: #374557;
    box-shadow: 0 0 0 3px rgba(55, 69, 87, 0.1);
}

.chat-input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 0.5rem 0;
    font-size: 0.95rem;
    color: var(--chat-text-primary);
    resize: none;
    outline: none;
    min-height: 24px;
    max-height: 120px;
    line-height: 1.5;
    font-family: inherit;
}

.chat-input::placeholder {
    color: var(--chat-text-muted);
}

.chat-send-btn {
    background: var(--chat-sent-bg);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 0.625rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    box-shadow: var(--chat-shadow);
}

.chat-send-btn:hover {
    transform: scale(1.05);
    background: #2d3748;
    box-shadow: 0 6px 20px rgba(55, 69, 87, 0.3);
}

.chat-send-btn:disabled {
    background: #cbd5e1;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Empty State */
.chat-empty-state {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: var(--chat-text-secondary);
    padding: 2rem;
}

.chat-empty-state iconify-icon {
    font-size: 4rem;
    color: var(--chat-text-muted);
    margin-bottom: 1rem;
}

.chat-empty-state h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--chat-text-primary);
    margin-bottom: 0.5rem;
}

.chat-empty-state p {
    font-size: 0.9rem;
    color: var(--chat-text-secondary);
}

/* Modal Styles */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    max-width: 500px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.modal-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--chat-text-primary);
}

.modal-close {
    color: var(--chat-text-muted);
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 6px;
    transition: colors 0.2s;
}

.modal-close:hover {
    color: var(--chat-text-secondary);
    background: #f1f5f9;
}

/* Form Styles */
.form-group {
    margin-bottom: 1rem;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--chat-text-primary);
    margin-bottom: 0.25rem;
}

.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid var(--chat-border);
    border-radius: 8px;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    background: white;
}

.form-input:focus, .form-select:focus, .form-textarea:focus {
    outline: none;
    border-color: #374557;
    box-shadow: 0 0 0 3px rgba(55, 69, 87, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

.form-help {
    font-size: 0.75rem;
    color: var(--chat-text-secondary);
    margin-top: 0.25rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.btn {
    padding: 0.625rem 1rem;
    border: none;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-secondary {
    background: #f1f5f9;
    color: var(--chat-text-secondary);
}

.btn-secondary:hover {
    background: #e2e8f0;
}

.btn-primary {
    background: #374557;
    color: white;
}

.btn-primary:hover {
    background: #2d3748;
}

/* Success/Error Notifications */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    z-index: 1001;
    animation: slideInNotification 0.3s ease-out;
}

@keyframes slideInNotification {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.notification.success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #34d399;
}

.notification.error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #f87171;
}

/* Responsive Design */
@media (max-width: 768px) {
    .chat-container {
        flex-direction: column;
        height: calc(100vh - var(--navbar-height) - 1rem);
        border-radius: 16px;
    }

    .chat-sidebar {
        width: 100%;
        height: 180px;
        border-right: none;
        border-bottom: 1px solid var(--chat-border);
    }

    .chat-main {
        height: calc(100% - 180px);
    }

    .message, .offer-message {
        max-width: 90%;
    }

    .offer-card {
        min-width: 280px;
    }

    .chat-messages {
        padding: 1rem;
        gap: 0.75rem;
    }

    .chat-input-container {
        padding: 1rem;
    }

    .chat-header {
        padding: 1rem;
    }

    .btn-create-offer {
        padding: 0.375rem 0.75rem;
        font-size: 0.8rem;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }

    .offer-actions {
        flex-direction: column;
        gap: 0.5rem;
    }

    .offer-meta {
        grid-template-columns: 1fr;
        gap: 0.5rem;
    }
}
</style>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('show_price_popup'))
            const modal = document.getElementById('priceOfferModal');
            if(modal) {
                modal.style.display = 'flex';
            }
        @endif

        const form = document.getElementById('priceOfferForm');
        if(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const price = document.getElementById('offerPrice').value;
                if(!price) return;

                // Format price to currency string
                const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(price);
                
                // Construct message
                const content = `Saya mengajukan penawaran harga sebesar ${formattedPrice}`;

                // Send message via existing chat functionality
                // We assume there is a way to send message. 
                // Since this is independent of the chat.js box scope, we might need to hit the endpoint directly.
                // Or try to leverage the existing form if possible, but existing form is inside Alpine/chat.js scope.
                // Let's us fetch to post directly.
                
                const chatId = "{{ $activeChat->id ?? '' }}";
                if(!chatId) return;

                fetch(`/chat/${chatId}/messages`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ content: content })
                })
                .then(response => response.json())
                .then(data => {
                    // Close modal
                    document.getElementById('priceOfferModal').style.display = 'none';
                    // Reload page to show new message or if chat.js uses polling/events it might auto update.
                    // But safe bet is strictly reload or let the user see it if socket works.
                    // Ideally we should just close modal and let the chat update.
                    // But if chat.js is not optimistic for external updates, we might need reload.
                    window.location.reload();
                })
                .catch(error => console.error('Error:', error));
            });
        }
    });

    function closePriceModal() {
        const modal = document.getElementById('priceOfferModal');
        if(modal) {
            modal.style.display = 'none';
        }
    }

    function openPriceModal() {
        const modal = document.getElementById('priceOfferModal');
        if(modal) {
            modal.style.display = 'flex';
        }
    }
</script>
@endpush

@section('content')
<div class="chat-container">
    <!-- Chat Sidebar -->
    <div class="chat-sidebar">
        <div class="chat-sidebar-header">
            <h2 class="chat-sidebar-title">Messages</h2>
            <p class="chat-sidebar-subtitle">Recent conversations</p>
        </div>

        <div class="chat-list" id="chatList">
            @forelse($chats as $chat)
                @php
                    $otherUser = null;
                    if (isset($chat->client_id) && $chat->client_id == auth()->id()) {
                        $otherUser = $chat->freelancer ?? null;
                    } else {
                        $otherUser = $chat->client ?? null;
                    }
                @endphp

                @if($otherUser)
                    <div class="chat-item {{ isset($activeChat) && $activeChat->id === $chat->id ? 'active' : '' }}"
                         data-chat-id="{{ $chat->id }}"
                         data-user-name="{{ $otherUser->name }}">
                        
                        <!-- Avatar -->
                        <div class="chat-avatar">
                            <img src="{{ $otherUser->profile->avatar_url ?? 'https://via.placeholder.com/52' }}"
                                 alt="{{ $otherUser->name }}">
                        </div>

                        <!-- Info -->
                        <div class="chat-info">
                            <div class="chat-name">{{ $otherUser->name }}</div>
                            <div class="chat-preview">
                                {{ $chat->messages->last()->content ?? 'Belum ada pesan' }}
                            </div>
                            @if($otherUser->profile && $otherUser->profile->skills)
                                <div class="chat-skills">
                                    @foreach(array_slice(explode(',', $otherUser->profile->skills), 0, 2) as $skill)
                                        <span class="chat-skill-tag">
                                            {{ trim($skill) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @empty
                <div class="p-4 text-center text-gray-500">
                    <iconify-icon icon="material-symbols:chat-bubble-outline" class="text-4xl mb-2"></iconify-icon>
                    <p class="text-sm">Belum ada percakapan</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Chat Main Area -->
    <div class="chat-main">
        @if(isset($activeChat) && $activeChat)
            @php
                $otherUser = null;
                if (isset($activeChat->client_id) && $activeChat->client_id == auth()->id()) {
                    $otherUser = $activeChat->freelancer ?? null;
                } else {
                    $otherUser = $activeChat->client ?? null;
                }
            @endphp

            @if($otherUser)
                <!-- Header -->
                <div class="chat-header">
                    <div class="chat-header-avatar">
                        <img src="{{ $otherUser->profile->avatar_url ?? 'https://via.placeholder.com/48' }}"
                             alt="{{ $otherUser->name }}">
                    </div>
                    <div class="chat-header-info">
                        <div class="chat-header-name">
                            {{ $otherUser->name }}
                        </div>
                        <div class="chat-header-status">
                            Online • {{ $otherUser->profile->skills ?? 'No skills listed' }}
                        </div>
                    </div>
                    
                    <!-- Add Offer Button -->
                    <div class="chat-header-actions">
                        @if(auth()->user()->role === 'freelancer')
                            <button onclick="openOfferModal()" class="btn-create-offer">
                                <iconify-icon icon="material-symbols:add"></iconify-icon>
                                Create Order
                            </button>
                        @elseif(auth()->user()->role === 'client')
                            <button onclick="openPriceModal()" class="btn-create-offer">
                                <iconify-icon icon="material-symbols:monetization-on-outline"></iconify-icon>
                                Buat Penawaran
                            </button>
                        @endif
                    </div>
                </div>

               <!-- Messages Section - Replace the existing messages section -->
<div class="chat-messages" id="chatMessages">
    @php
        $allItems = collect();
        
        // Add messages
        foreach($activeChat->messages as $msg) {
            $allItems->push((object)[
                'type' => 'message',
                'data' => $msg,
                'created_at' => $msg->created_at
            ]);
        }
        
        // Add offers - menggunakan method getAllOffers()
        $offers = $activeChat->getAllOffers();
        foreach($offers as $offer) {
            $allItems->push((object)[
                'type' => 'offer',
                'data' => $offer,
                'created_at' => $offer->created_at
            ]);
        }
        
        // Sort by created_at
        $allItems = $allItems->sortBy('created_at');
    @endphp

    @forelse($allItems as $item)
        @if($item->type === 'message')
            @php 
                $msg = $item->data; 
                $isPriceOffer = Str::startsWith($msg->content, 'Saya mengajukan penawaran harga sebesar');
            @endphp

            @if($isPriceOffer)
                <div class="offer-message {{ $msg->sender_id == auth()->id() ? 'sent' : 'received' }}">
                    <div class="offer-avatar">
                        <img src="{{ $msg->sender->profile->avatar_url ?? 'https://via.placeholder.com/32' }}"
                             alt="{{ $msg->sender->name }}">
                    </div>
                    <div class="offer-card" style="border-left: 5px solid #10b981;">
                        <div class="offer-header" style="padding: 1rem; background: #fff; border-bottom: 1px solid #eee;">
                            <div class="offer-title" style="color: #333; margin-bottom: 0.25rem; font-size: 1rem;">
                                <iconify-icon icon="material-symbols:local-offer-outline" style="color: #10b981; vertical-align: middle; margin-right: 5px;"></iconify-icon>
                                Penawaran Harga
                            </div>
                            <div class="offer-time" style="color: #888; text-align: left;">{{ $msg->created_at->format('H:i A') }}</div>
                        </div>
                        <div class="offer-body" style="padding: 1.25rem;">
                            @php
                                $offerJobTitle = null;
                                if(isset($activeChat->job)) {
                                    $offerJobTitle = $activeChat->job->title;
                                } else {
                                    // Fallback: Try to parse title from the first message
                                    $firstMsg = $activeChat->messages->sortBy('created_at')->first();
                                    if($firstMsg && Str::startsWith($firstMsg->content, 'Halo, saya tertarik dengan jasa Anda : ')) {
                                        $offerJobTitle = str_replace('Halo, saya tertarik dengan jasa Anda : ', '', $firstMsg->content);
                                    }
                                }
                            @endphp

                            @if($offerJobTitle)
                                <div style="font-size: 0.9rem; color: #555; text-align: center; margin-bottom: 0.5rem; font-weight: 500;">
                                    {{ $offerJobTitle }}
                                </div>
                            @endif

                            <div style="font-size: 1.5rem; font-weight: 800; color: #10b981; text-align: center; margin: 0.5rem 0;">
                                {{ str_replace('Saya mengajukan penawaran harga sebesar ', '', $msg->content) }}
                            </div>

                        </div>
                    </div>
                </div>
            @else
                <div class="message {{ $msg->sender_id == auth()->id() ? 'sent' : 'received' }}">
                    <div class="message-avatar">
                        <img src="{{ $msg->sender->profile->avatar_url ?? 'https://via.placeholder.com/32' }}"
                             alt="{{ $msg->sender->name }}">
                    </div>
                    <div class="message-content">
                        {{ $msg->content }}
                        <div class="message-time">
                            {{ $msg->created_at->format('H:i A') }}
                            @if($msg->sender_id == auth()->id())
                                <span class="message-status">
                                    <iconify-icon icon="material-symbols:check" style="font-size: 0.75rem; color: var(--chat-accent-green);"></iconify-icon>
                                    <iconify-icon icon="material-symbols:check" style="font-size: 0.75rem; margin-left: -0.25rem; color: var(--chat-accent-green);"></iconify-icon>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        @elseif($item->type === 'offer')
            @php $offer = $item->data; @endphp
            <div class="offer-message {{ $offer->freelancer_id == auth()->id() ? 'sent' : 'received' }}">
                <div class="offer-avatar">
                    @if($offer->freelancer_id == auth()->id())
                        <img src="{{ auth()->user()->profile->avatar_url ?? 'https://via.placeholder.com/36' }}"
                             alt="{{ auth()->user()->name }}">
                    @else
                        <img src="{{ $offer->freelancer->profile->avatar_url ?? 'https://via.placeholder.com/36' }}"
                             alt="{{ $offer->freelancer->name }}">
                    @endif
                </div>
                <div class="offer-card">
                    <div class="offer-header">
                        <div class="offer-title">
                            <iconify-icon icon="material-symbols:work-outline"></iconify-icon>
                            {{ $offer->title }}
                        </div>
                        <div class="offer-meta">
                            <div class="offer-meta-item">
                                <iconify-icon icon="material-symbols:payments-outline"></iconify-icon>
                                <span>Rp {{ number_format($offer->final_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="offer-meta-item">
                                <iconify-icon icon="material-symbols:schedule-outline"></iconify-icon>
                                <span>{{ \Carbon\Carbon::parse($offer->deadline)->format('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="offer-time">{{ $offer->created_at->format('H:i A') }}</div>
                    </div>
                    
                    <div class="offer-body">
                        @if($offer->description)
                            <div class="offer-description">
                                {{ Str::limit($offer->description, 120) }}
                            </div>
                        @endif

                        <div class="offer-price-section">
                            <div class="offer-price">
                                Rp {{ number_format($offer->final_price, 0, ',', '.') }}
                            </div>
                            <div class="offer-deadline">
                                <iconify-icon icon="material-symbols:event-available-outline"></iconify-icon>
                                {{ \Carbon\Carbon::parse($offer->deadline)->diffForHumans() }}
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <span class="offer-status {{ $offer->status }}">
                                @if($offer->status === 'pending')
                                    <iconify-icon icon="material-symbols:pending-outline"></iconify-icon>
                                    Menunggu
                                @elseif($offer->status === 'accepted')
                                    <iconify-icon icon="material-symbols:check-circle-outline"></iconify-icon>
                                    Diterima
                                @elseif($offer->status === 'rejected')
                                    <iconify-icon icon="material-symbols:cancel-outline"></iconify-icon>
                                    Ditolak
                                @elseif($offer->status === 'completed')
                                    <iconify-icon icon="material-symbols:task-alt"></iconify-icon>
                                    Selesai
                                @endif
                            </span>

                            @if($offer->job_id && $offer->job)
                                <small style="color: var(--chat-text-secondary);">
                                    Job: {{ $offer->job->title }}
                                </small>
                            @endif
                        </div>
                        
                        <!-- Action buttons based on user role and offer status -->
                        @if($offer->status === 'pending')
                            @if($offer->client_id == auth()->id())
                                <!-- Client can accept/reject -->
                                <div class="offer-actions">
                                    <form action="{{ route('offers.accept', $offer) }}" method="POST" style="flex: 1;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-offer btn-accept">
                                            <iconify-icon icon="material-symbols:check"></iconify-icon>
                                            Accept
                                        </button>
                                    </form>
                                    <form action="{{ route('offers.reject', $offer) }}" method="POST" style="flex: 1;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-offer btn-reject">
                                            <iconify-icon icon="material-symbols:close"></iconify-icon>
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            @else
                                <!-- Freelancer can only view -->
                                <div class="offer-actions">
                                    <a href="{{ route('offers.show', $offer) }}" class="btn-offer btn-details">
                                        <iconify-icon icon="material-symbols:visibility-outline"></iconify-icon>
                                        View Details
                                    </a>
                                </div>
                            @endif
                        @else
                            <!-- Show details button for completed/accepted/rejected offers -->
                            <div class="offer-actions">
                                <a href="{{ route('offers.show', $offer) }}" class="btn-offer btn-details">
                                    <iconify-icon icon="material-symbols:visibility-outline"></iconify-icon>
                                    View Details
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @empty
        <div class="text-center text-gray-500 py-8">
            <iconify-icon icon="material-symbols:chat-bubble-outline" class="text-4xl mb-2"></iconify-icon>
            <p>Belum ada pesan atau penawaran</p>
        </div>
    @endforelse
</div>

                <!-- Chat Input -->
                <div class="chat-input-container">
                    <form action="{{ route('chat.message.store', $activeChat) }}" method="POST">
                        @csrf
                        <div class="chat-input-wrapper">
                            <textarea class="chat-input"
                                      name="content"
                                      placeholder="Ketik pesan Anda..."
                                      rows="1"
                                      id="messageInput"
                                      required></textarea>
                            <button type="submit" class="chat-send-btn" id="sendBtn">
                                <iconify-icon icon="material-symbols:send" style="font-size: 1.25rem;"></iconify-icon>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="chat-empty-state">
                <iconify-icon icon="material-symbols:chat-bubble-outline"></iconify-icon>
                <h3>Pilih Percakapan</h3>
                <p>Pilih percakapan dari daftar untuk mulai chat</p>
            </div>
        @endif
    </div>
</div>

<!-- Create Offer Modal (only show for freelancers) -->
@if(auth()->user()->role === 'freelancer' && isset($activeChat) && $activeChat)
<div id="createOfferModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="p-6">
            <div class="modal-header">
                <h3 class="modal-title">Buat Penawaran</h3>
                <button onclick="closeOfferModal()" class="modal-close">
                    <iconify-icon icon="material-symbols:close" style="font-size: 1.5rem;"></iconify-icon>
                </button>
            </div>

            <form id="offerForm" action="{{ route('offers.store') }}" method="POST">
                @csrf
                <input type="hidden" name="client_id" value="{{ $activeChat->client_id }}">
                
                <!-- Job Selection -->
                <div class="form-group">
                    <label class="form-label">Pilih Job/Project</label>
                    <select name="job_id" required class="form-select">
                        <option value="">-- Pilih Job --</option>
                        @forelse($availableJobs ?? [] as $job)
                            <option value="{{ $job->id }}" {{ (isset($activeChat) && $activeChat->job_id == $job->id) ? 'selected' : '' }}>
                                {{ $job->title }} - Rp {{ number_format($job->starting_price ?? 0, 0, ',', '.') }}
                            </option>
                        @empty
                            <option value="" disabled>Anda belum punya job</option>
                        @endforelse
                    </select>
                    <p class="form-help">Pilih job yang ingin Anda ajukan penawaran</p>
                </div>
                
                <!-- Offer Title -->
                <div class="form-group">
                    <label class="form-label">Judul Penawaran</label>
                    <input type="text" name="title" required class="form-input"
                           value="{{ isset($activeChat->job) ? $activeChat->job->title : '' }}"
                           placeholder="Misal: UI Website Toko Pakaian">
                </div>

                <!-- Offer Description -->
                <div class="form-group">
                    <label class="form-label">Deskripsi Penawaran</label>
                    <textarea name="description" required class="form-textarea"
                              placeholder="Jelaskan detail project yang akan dikerjakan..."></textarea>
                </div>

                <!-- Price and Deadline -->
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="final_price" required min="0" class="form-input"
                               value="{{ isset($activeChat->job) ? $activeChat->job->starting_price : '' }}"
                               placeholder="700000">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" required class="form-input"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="button" onclick="closeOfferModal()" class="btn btn-secondary">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Kirim Penawaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif




<!-- Price Offer Modal -->
<div id="priceOfferModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Penawaran Harga</h3>
            <button type="button" class="modal-close" onclick="closePriceModal()">
                <iconify-icon icon="material-symbols:close"></iconify-icon>
            </button>
        </div>
        <div class="modal-body p-6">
            @if(isset($activeChat->job))
                <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h4 class="font-bold text-gray-800">{{ $activeChat->job->title }}</h4>
                    <p class="text-sm text-gray-600 mt-1">Starting Price: <span class="font-semibold text-blue-600">Rp {{ number_format($activeChat->job->starting_price, 0, ',', '.') }}</span></p>
                </div>
            @endif
            <p class="mb-4 text-gray-600">Masukkan harga penawaran Anda untuk jasa ini:</p>
            <form id="priceOfferForm">
                <div class="form-group">
                    <label class="form-label">Harga Penawaran (Rp)</label>
                    <input type="number" id="offerPrice" class="form-input" placeholder="Contoh: 500000" min="0" required>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50" onclick="closePriceModal()">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Kirim Penawaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Modal functions
function openOfferModal() { // Membuka modal pembuatan penawaran
    document.getElementById('createOfferModal').style.display = 'flex';
}

function closeOfferModal() { // Menutup modal pembuatan penawaran
    document.getElementById('createOfferModal').style.display = 'none';
}

// Close modal when clicking outside
document.addEventListener('click', function(e) { // Event listener untuk menutup modal saat klik di luar area
    const modal = document.getElementById('createOfferModal');
    if (e.target === modal) {
        closeOfferModal();
    }
});

// Show notification
function showNotification(message, type = 'success') { // Menampilkan notifikasi popup (toast)
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => {
        notification.remove();
    });

    // Create new notification
    const notification = document.createElement('div');
    notification.className = `notification ${type}`; // Set kelas CSS berdasarkan tipe (success/error)
    notification.textContent = message;
    document.body.appendChild(notification); // Tambahkan ke body

    // Auto remove after 5 seconds
    setTimeout(() => { // Hapus notifikasi otomatis setelah 5 detik
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Handle offer form submission
document.addEventListener('DOMContentLoaded', function() { // Menjalankan script setelah DOM siap
    const offerForm = document.getElementById('offerForm');
    if (offerForm) {
        offerForm.addEventListener('submit', function(e) { // Event listener submit form penawaran
            e.preventDefault(); // Mencegah reload halaman default
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<iconify-icon icon="material-symbols:hourglass-empty"></iconify-icon> Mengirim...'; // Ubah tombol jadi loading
            submitBtn.disabled = true; // Disable tombol
            
            const formData = new FormData(this); // Ambil data form
            
            fetch(this.action, { // Kirim data via Fetch API
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeOfferModal();
                    showNotification('Penawaran berhasil dikirim!', 'success');
                    
                    // Add offer to chat immediately for better UX
                    setTimeout(() => {
                        location.reload(); // Reload halaman untuk menampilkan penawaran baru
                    }, 1000);
                } else {
                    throw new Error(data.message || 'Unknown error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan: ' + error.message, 'error');
            })
            .finally(() => { // Reset tombol kembali normal
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    }

    // Handle offer action buttons
    const offerForms = document.querySelectorAll('form[action*="offers"]');
    offerForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Add loading state
            submitBtn.innerHTML = '<iconify-icon icon="material-symbols:hourglass-empty"></iconify-icon>';
            submitBtn.disabled = true;
            
            // Re-enable after form submission
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });
    });

    // Chat item selection
    const chatItems = document.querySelectorAll('.chat-item');
    chatItems.forEach(item => {
        item.addEventListener('click', function() { // Klik pada list chat sidebar
            const chatId = this.getAttribute('data-chat-id');
            if (chatId) {
                // Redirect ke halaman chat yang diklik
                window.location.href = `{{ route(auth()->user()->role . '.chat') }}?chat_id=${chatId}`;
            }
        });
    });

    // Auto resize textarea
    const messageInput = document.getElementById('messageInput');
    if (messageInput) {
        messageInput.addEventListener('input', function() { // Event saat mengetik
            this.style.height = 'auto'; // Reset tinggi
            this.style.height = (this.scrollHeight) + 'px'; // Set tinggi sesuai konten
        });
        
        // Submit on Enter (without Shift)
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) { // Jika tekan Enter tanpa Shift
                e.preventDefault();
                const form = this.closest('form');
                if (this.value.trim()) {
                    form.submit(); // Kirim form
                }
            }
        });
    }

    // Scroll to bottom of chat
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight; // Scroll otomatis ke pesan paling bawah
    }

    // Real-time chat updates (if using Laravel Echo)
    if (window.Echo && window.currentChatId) {
        window.Echo.private(`chat.${window.currentChatId}`) // Subscribe ke channel private chat
            .listen('MessageSent', (e) => { // Dengar event MessageSent
                appendMessage(e.message); // Tampilkan pesan baru
            })
            .listen('OfferSent', (e) => { // Dengar event OfferSent
                // Reload page to show new offer
                location.reload();
            });
    }
});

// Function to append new messages (for real-time updates)
function appendMessage(message) { // Menambahkan pesan baru ke tampilan secara dinamis
    const chatMessages = document.getElementById('chatMessages');
    const isOwnMessage = message.sender_id == window.userId;
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${isOwnMessage ? 'sent' : 'received'}`; // Set kelas CSS
    
    // Inject HTML pesan
    messageDiv.innerHTML = `
        <div class="message-avatar">
            <img src="${message.sender.profile?.avatar_url || 'https://via.placeholder.com/32'}"
                 alt="${message.sender.name}">
        </div>
        <div class="message-content">
            ${message.content}
            <div class="message-time">
                ${new Date(message.created_at).toLocaleTimeString('en-US', {hour: '2-digit', minute: '2-digit'})}
                ${isOwnMessage ? `
                    <span class="message-status">
                        <iconify-icon icon="material-symbols:check" style="font-size: 0.75rem; color: var(--chat-accent-green);"></iconify-icon>
                        <iconify-icon icon="material-symbols:check" style="font-size: 0.75rem; margin-left: -0.25rem; color: var(--chat-accent-green);"></iconify-icon>
                    </span>
                ` : ''}
            </div>
        </div>
    `;
    
    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight; // Scroll ke bawah
}

// Set current chat data for Echo
window.currentChatId = "{{ isset($activeChat) ? $activeChat->id : '' }}";
window.userId = "{{ auth()->id() }}";
</script>
@endpush