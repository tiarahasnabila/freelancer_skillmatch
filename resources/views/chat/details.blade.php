{{-- 
    Halaman Detail Penawaran
    Menampilkan rincian penawaran proyek yang dikirim melalui chat, termasuk harga, deadline, dan status.
--}}
@extends('layouts.app')

@section('title', 'Detail Offer - SkillMatch')
@section('page-title', 'Detail Offer')

@section('navigation')
    <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:dashboard"></iconify-icon>
        </div>
        <span class="nav-text">Dashboard</span>
    </a>

    <a href="{{ route(auth()->user()->role . '.chat') }}" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:chat"></iconify-icon>
        </div>
        <span class="nav-text">Chat</span>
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
    --primary-bg: #f8fafc;
    --secondary-bg: #ffffff;
    --border-color: #e2e8f0;
    --text-primary: #1a202c;
    --text-secondary: #718096;
    --text-muted: #a0aec0;
    --accent-color: #374557;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
    --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
    --border-radius: 16px;
}

.offer-detail-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem 1rem;
    background: var(--primary-bg);
    min-height: calc(100vh - var(--navbar-height));
}

.offer-detail-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--border-color);
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    background: var(--secondary-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: var(--shadow-sm);
}

.back-button:hover {
    background: var(--accent-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: var(--shadow-lg);
    text-decoration: none;
}

.offer-detail-title {
    flex: 1;
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}

.offer-detail-card {
    background: var(--secondary-bg);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.offer-header-section {
    background: var(--gradient-primary);
    color: white;
    padding: 2rem;
    position: relative;
    overflow: hidden;
}

.offer-header-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0) rotate(0deg); }
    50% { transform: translate(-20px, -20px) rotate(180deg); }
}

.project-title {
    font-size: 1.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    position: relative;
    z-index: 1;
}

.project-meta {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    position: relative;
    z-index: 1;
}

.meta-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.meta-label {
    font-size: 0.875rem;
    opacity: 0.9;
    font-weight: 500;
}

.meta-value {
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.offer-body-section {
    padding: 2rem;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.description-content {
    background: #f8fafc;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    line-height: 1.7;
    color: var(--text-secondary);
}

.description-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.description-list li {
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
    border-bottom: 1px solid #e2e8f0;
}

.description-list li:last-child {
    border-bottom: none;
}

.description-list li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--success-color);
    font-weight: bold;
    font-size: 1.1rem;
}

.output-section {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.output-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #0c4a6e;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.output-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.output-list li {
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
    color: #0369a1;
}

.output-list li::before {
    content: '→';
    position: absolute;
    left: 0;
    color: #0284c7;
    font-weight: bold;
}

.price-section {
    background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
    border: 2px solid #86efac;
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.price-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(34, 197, 94, 0.1) 0%, transparent 70%);
    animation: pulse 4s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 0.8; }
}

.price-label {
    font-size: 1.125rem;
    font-weight: 600;
    color: #065f46;
    margin-bottom: 0.5rem;
    position: relative;
    z-index: 1;
}

.price-value {
    font-size: 3rem;
    font-weight: 900;
    color: #047857;
    margin-bottom: 0.5rem;
    position: relative;
    z-index: 1;
}

.price-note {
    font-size: 0.875rem;
    color: #059669;
    position: relative;
    z-index: 1;
}

.status-section {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    border-radius: 20px;
    font-size: 1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: var(--shadow-lg);
}

.status-badge.pending {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
    border: 2px solid #f59e0b;
}

.status-badge.accepted {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    border: 2px solid #10b981;
}

.status-badge.rejected {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
    border: 2px solid #ef4444;
}

.status-badge.completed {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #1e40af;
    border: 2px solid #3b82f6;
}

.action-section {
    padding: 2rem;
    background: #fafafa;
    border-top: 1px solid var(--border-color);
}

.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    min-width: 140px;
    box-shadow: var(--shadow-sm);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    text-decoration: none;
}

.btn-accept {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.btn-accept:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    color: white;
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.btn-reject:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    color: white;
}

.btn-secondary {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
    color: white;
}

.btn-chat {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
}

.btn-chat:hover {
    background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
    color: white;
}

/* Responsive Design */
@media (max-width: 768px) {
    .offer-detail-container {
        padding: 1rem 0.5rem;
    }

    .offer-detail-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .offer-detail-title {
        font-size: 1.5rem;
    }

    .project-meta {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .offer-header-section, .offer-body-section {
        padding: 1.5rem;
    }

    .price-value {
        font-size: 2.5rem;
    }

    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }

    .btn {
        min-width: auto;
    }
}

/* Loading States */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn:disabled:hover {
    transform: none;
    box-shadow: var(--shadow-sm);
}

/* Animations */
.offer-detail-card {
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Success/Error Messages */
.alert {
    padding: 1rem 1.5rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    font-weight: 500;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #34d399;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #f87171;
}
</style>
@endpush

@section('content')
<div class="offer-detail-container">
    <!-- Header -->
    <div class="offer-detail-header">
        <a href="{{ route(auth()->user()->role . '.chat') }}" class="back-button">
            <iconify-icon icon="material-symbols:arrow-back"></iconify-icon>
            Kembali ke Chat
        </a>
        <h1 class="offer-detail-title">Detail Penawaran</h1>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success')) {{-- Notifikasi sukses aksi (terima/tolak/bayar) --}}
        <div class="alert alert-success">
            <iconify-icon icon="material-symbols:check-circle-outline"></iconify-icon>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <iconify-icon icon="material-symbols:error-outline"></iconify-icon>
            {{ session('error') }}
        </div>
    @endif

<!-- Offer Detail Card -->
    <div class="offer-detail-card">
        <!-- Header Section -->
        <div class="offer-header-section">
            <h2 class="project-title">
                <iconify-icon icon="material-symbols:work-outline"></iconify-icon>
                {{ $offer->title }}
            </h2>
            
            <div class="project-meta">
                <div class="meta-item">
                    <div class="meta-label">Client</div>
                    <div class="meta-value">
                        <iconify-icon icon="material-symbols:person-outline"></iconify-icon>
                        {{ $offer->client->name }}
                    </div>
                </div>
                
                <div class="meta-item">
                    <div class="meta-label">Revisi</div>
                    <div class="meta-value">
                        <iconify-icon icon="material-symbols:edit-outline"></iconify-icon>
                        {{ $offer->revision_count ?? 2 }}x
                    </div>
                </div>
                
                <div class="meta-item">
                    <div class="meta-label">Mulai</div>
                    <div class="meta-value">
                        <iconify-icon icon="material-symbols:calendar-today-outline"></iconify-icon>
                        {{ $offer->created_at->format('d M Y') }}
                    </div>
                </div>
                
                <div class="meta-item">
                    <div class="meta-label">Deadline</div>
                    <div class="meta-value">
                        <iconify-icon icon="material-symbols:schedule-outline"></iconify-icon>
                        {{ \Carbon\Carbon::parse($offer->deadline)->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Body Section -->
        <div class="offer-body-section">
            <!-- Description -->
            <h3 class="section-title">
                <iconify-icon icon="material-symbols:description-outline"></iconify-icon>
                Deskripsi Proyek
            </h3>
            
            <div class="description-content">
                @php
                    $descriptions = explode("\n", $offer->description);
                @endphp
                
                <ul class="description-list">
                    @foreach($descriptions as $desc)
                        @if(trim($desc))
                            <li>{{ trim($desc) }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Output Section (if available) -->
            @if($offer->deliverables)
                <div class="output-section">
                    <h4 class="output-title">
                        <iconify-icon icon="material-symbols:assignment-turned-in-outline"></iconify-icon>
                        Output yang Akan Diberikan
                    </h4>
                    <ul class="output-list">
                        @foreach(explode("\n", $offer->deliverables) as $deliverable)
                            @if(trim($deliverable))
                                <li>{{ trim($deliverable) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Price Section -->
            <div class="price-section">
                <div class="price-label">Total Harga Proyek</div>
                <div class="price-value">Rp{{ number_format($offer->final_price, 0, ',', '.') }}</div>
                <div class="price-note">Sudah termasuk revisi dan konsultasi</div>
            </div>

<!-- Status -->
            <div class="status-section">
                <div class="status-badge {{ $offer->status }}">
                    @if($offer->status === 'pending')
                        <iconify-icon icon="material-symbols:pending-outline"></iconify-icon>
                        Menunggu Konfirmasi
                    @elseif($offer->status === 'accepted')
                        <iconify-icon icon="material-symbols:check-circle-outline"></iconify-icon>
                        Penawaran Diterima
                    @elseif($offer->status === 'rejected')
                        <iconify-icon icon="material-symbols:cancel-outline"></iconify-icon>
                        Penawaran Ditolak
                    @elseif($offer->status === 'completed')
                        <iconify-icon icon="material-symbols:task-alt"></iconify-icon>
                        Proyek Selesai
                    @endif
                </div>
            </div>

            <!-- Job Information (if linked to a job) -->
            @if($offer->job_id && $offer->job)
                <div class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h4 class="font-semibold text-blue-800 mb-2 flex items-center gap-2">
                        <iconify-icon icon="material-symbols:work-outline"></iconify-icon>
                        Job Terkait
                    </h4>
                    <p class="text-blue-700">{{ $offer->job->title }}</p>
                    <p class="text-sm text-blue-600 mt-1">
                        Budget: Rp{{ number_format($offer->job->budget, 0, ',', '.') }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Action Section -->
        @if($offer->status === 'pending' || $offer->status === 'accepted')
            <div class="action-section">
                <div class="action-buttons">
                    @if($offer->status === 'pending' && $offer->client_id == auth()->id())
                        <!-- Client can accept/reject -->
                        <form action="{{ route('offers.accept', $offer) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-accept" onclick="return confirm('Apakah Anda yakin ingin menerima penawaran ini?')">
                                <iconify-icon icon="material-symbols:check"></iconify-icon>
                                Terima Penawaran
                            </button>
                        </form>
                        
                        <form action="{{ route('offers.reject', $offer) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-reject" onclick="return confirm('Apakah Anda yakin ingin menolak penawaran ini?')">
                                <iconify-icon icon="material-symbols:close"></iconify-icon>
                                Tolak Penawaran
                            </button>
                        </form>
                    @endif

                    <!-- Chat Button -->
                    <!-- <a href="{{ route(auth()->user()->role . '.chat') }}?chat_id={{ $offer->client_id == auth()->id() ? $offer->freelancer_id : $offer->client_id }}" class="btn btn-chat"> -->
                    <a href="{{ route(auth()->user()->role . '.chat') }}?offer_id={{ $offer->id }}" class="btn btn-chat">
                    <iconify-icon icon="material-symbols:chat"></iconify-icon>
                        Chat dengan {{ $offer->client_id == auth()->id() ? 'Freelancer' : 'Client' }}
                    </a>

@if($offer->status === 'accepted')
                        <!-- Mark as Completed (for freelancer) -->
                        @if($offer->freelancer_id == auth()->id())
                            <form action="{{ route('offers.complete', $offer) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-secondary" onclick="return confirm('Apakah proyek sudah selesai?')">
                                    <iconify-icon icon="material-symbols:task-alt"></iconify-icon>
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        @else
            <!-- For completed/rejected offers -->
            <div class="action-section">
                <div class="action-buttons">
                    <a href="{{ route(auth()->user()->role . '.chat') }}" class="btn btn-chat">
                        <iconify-icon icon="material-symbols:chat"></iconify-icon>
                        Kembali ke Chat
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add loading states to buttons
    const actionButtons = document.querySelectorAll('.btn[type="submit"]');
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Add loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<iconify-icon icon="material-symbols:hourglass-empty"></iconify-icon> Processing...';
            this.disabled = true;
            
            // Re-enable after form submission (in case of errors)
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 5000);
        });
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease-out';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // Smooth scroll animation for page load
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>
@endpush