{{-- 
    Halaman Daftar Layanan (Freelancer)
    Menampilkan semua layanan yang dibuat oleh freelancer dengan opsi edit dan hapus.
--}}
@extends('layouts.freelancer')

@section('title', 'Services - SkillMatch')
@section('page-title', 'Services')

@section('content')
<style>
/* Services Section Container */
.services-section {
    background: var(--bg-primary, #ffffff);
    border-radius: 16px;
    padding: 1.75rem 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow-sm, 0 1px 3px rgba(0, 0, 0, 0.05));
    border: 1px solid var(--border-color, #e2e8f0);
    width: 100%;
    max-width: 1200px;
    transition: all 0.25s ease;
}

/* Header Section */
.services-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid var(--border-light, #f1f5f9);
    flex-wrap: wrap;
    gap: 1rem;
}

.services-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.services-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary, #1e293b);
    margin: 0;
}

.services-count-badge {
    background: var(--bg-muted, #f1f5f9);
    color: var(--text-secondary, #64748b);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 1px solid var(--border-color, #e2e8f0);
}

.add-service-btn {
    background: var(--primary-color, #38C1B9);
    color: white;
    border: none;
    padding: 0.7rem 1.4rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(56, 193, 185, 0.25);
}

.add-service-btn:hover {
    background: var(--primary-hover, #2da89f);
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(56, 193, 185, 0.35);
    color: white;
    text-decoration: none;
}

.add-service-btn iconify-icon {
    font-size: 1.2rem;
}

/* Services Grid Layout */
.services-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
    width: 100%;
}

/* Service Card Component */
.service-card {
    background: var(--bg-primary, #ffffff);
    border-radius: 14px;
    border: 1px solid var(--border-color, #e2e8f0);
    overflow: hidden;
    transition: all 0.25s ease;
    display: flex;
    flex-direction: column;
    position: relative;
    box-shadow: var(--shadow-sm, 0 1px 3px rgba(0, 0, 0, 0.04));
}

.service-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md, 0 10px 22px rgba(0, 0, 0, 0.08));
    border-color: var(--primary-color, #38C1B9);
}

/* Thumbnail / Media Container */
.service-thumb-wrapper {
    position: relative;
    width: 100%;
    height: 180px;
    background: var(--bg-muted, #f1f5f9);
    overflow: hidden;
}

.service-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
}

.service-card:hover .service-thumb {
    transform: scale(1.04);
}

/* Thumbnail Fallback / Placeholder */
.service-thumb-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(56, 193, 185, 0.08) 0%, rgba(56, 193, 185, 0.18) 100%);
    color: var(--primary-color, #38C1B9);
    gap: 0.5rem;
}

.service-thumb-placeholder iconify-icon {
    font-size: 2.75rem;
    opacity: 0.85;
}

.service-thumb-placeholder span {
    font-size: 0.85rem;
    font-weight: 600;
    opacity: 0.9;
    text-transform: capitalize;
}

/* Badges on Thumbnail */
.service-thumb-badges {
    position: absolute;
    top: 12px;
    left: 12px;
    right: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    pointer-events: none;
    z-index: 2;
}

.category-pill {
    background: rgba(15, 23, 42, 0.75);
    backdrop-filter: blur(6px);
    color: #ffffff;
    padding: 0.25rem 0.65rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

.status-pill {
    padding: 0.25rem 0.65rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    backdrop-filter: blur(6px);
}

.status-pill.available {
    background: rgba(16, 185, 129, 0.9);
    color: #ffffff;
}

.status-pill.unavailable {
    background: rgba(100, 116, 139, 0.85);
    color: #ffffff;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #ffffff;
    display: inline-block;
}

.status-pill.available .status-dot {
    animation: pulseDot 2s infinite;
}

@keyframes pulseDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.85); }
}

/* Service Card Body */
.service-card-body {
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.service-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-primary, #1e293b);
    margin: 0 0 0.5rem 0;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.8rem;
}

.service-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.2s ease;
}

.service-title a:hover {
    color: var(--primary-color, #38C1B9);
}

.service-description {
    color: var(--text-secondary, #64748b);
    font-size: 0.875rem;
    line-height: 1.5;
    margin: 0 0 1rem 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}

/* Meta Information (Portfolio Link / Video) */
.service-meta-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.service-meta-item {
    font-size: 0.75rem;
    color: var(--text-secondary, #64748b);
    background: var(--bg-muted, #f1f5f9);
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    text-decoration: none;
    border: 1px solid var(--border-light, #f1f5f9);
    transition: all 0.2s ease;
}

.service-meta-item:hover {
    color: var(--primary-color, #38C1B9);
    border-color: var(--primary-color, #38C1B9);
}

/* Service Card Footer */
.service-card-footer {
    border-top: 1px solid var(--border-light, #f1f5f9);
    padding-top: 1rem;
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}

.service-price-wrapper {
    display: flex;
    flex-direction: column;
}

.service-price-label {
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--text-muted, #94a3b8);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.service-price {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--primary-color, #38C1B9);
    margin: 0;
    line-height: 1.2;
}

/* Action Buttons */
.service-actions {
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.action-btn-view {
    background: rgba(59, 130, 246, 0.1);
    color: #2563eb;
    border: 1px solid rgba(59, 130, 246, 0.2);
    padding: 0.45rem 0.8rem;
    border-radius: 8px;
    font-size: 0.825rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

.action-btn-view:hover {
    background: #2563eb;
    color: #ffffff;
    transform: translateY(-1px);
    text-decoration: none;
}

.action-btn-edit {
    background: var(--bg-muted, #f1f5f9);
    color: var(--text-primary, #1e293b);
    border: 1px solid var(--border-color, #e2e8f0);
    padding: 0.45rem 0.8rem;
    border-radius: 8px;
    font-size: 0.825rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

.action-btn-edit:hover {
    background: var(--text-primary, #1e293b);
    color: #ffffff;
    border-color: var(--text-primary, #1e293b);
    transform: translateY(-1px);
    text-decoration: none;
}

.action-btn-delete {
    background: rgba(239, 68, 68, 0.08);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
    padding: 0.45rem 0.55rem;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.action-btn-delete:hover {
    background: #ef4444;
    color: #ffffff;
    border-color: #ef4444;
    transform: translateY(-1px);
}

/* Empty State Component */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-secondary, #64748b);
    grid-column: 1 / -1;
    background: var(--bg-secondary, #f8fafc);
    border-radius: 12px;
    border: 2px dashed var(--border-color, #e2e8f0);
}

.empty-state-icon {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    color: var(--text-muted, #94a3b8);
}

.empty-state h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-primary, #1e293b);
    margin-bottom: 0.5rem;
}

.empty-state p {
    font-size: 0.95rem;
    margin-bottom: 1.5rem;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

.empty-state-btn {
    background: var(--primary-color, #38C1B9);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(56, 193, 185, 0.25);
}

.empty-state-btn:hover {
    background: var(--primary-hover, #2da89f);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(56, 193, 185, 0.35);
    color: white;
    text-decoration: none;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .services-section {
        padding: 1.25rem;
    }

    .services-list {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Services Section -->
<div class="services-section">
    {{-- Flash Messages --}}
    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); color: #047857; padding: 0.9rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; border: 1px solid rgba(16, 185, 129, 0.3); display: flex; align-items: center; gap: 0.6rem;">
            <iconify-icon icon="material-symbols:check-circle" style="font-size: 1.3rem; color: #10b981;"></iconify-icon>
            <div><strong>Berhasil!</strong> {{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.1); color: #b91c1c; padding: 0.9rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; border: 1px solid rgba(239, 68, 68, 0.3); display: flex; align-items: center; gap: 0.6rem;">
            <iconify-icon icon="material-symbols:error" style="font-size: 1.3rem; color: #ef4444;"></iconify-icon>
            <div><strong>Peringatan!</strong> {{ session('error') }}</div>
        </div>
    @endif

    {{-- Header Section: Judul, Jumlah, dan Tombol Tambah --}}
    <div class="services-header">
        <div class="services-header-left">
            <h2 class="services-title">Services</h2>
            <span class="services-count-badge">{{ $jobs->count() }} Total Jasa</span>
        </div>
        <a href="{{ route('freelancer.services.create') }}" class="add-service-btn">
            <iconify-icon icon="material-symbols:add-circle-outline"></iconify-icon>
            <span>Add Service</span>
        </a>
    </div>

    {{-- Services Grid List --}}
    <div class="services-list" id="servicesList">
        @if($jobs->count() > 0)
            @foreach($jobs as $job)
                <div class="service-card" data-service="{{ strtolower(str_replace(' ', '-', $job->title)) }}" data-status="{{ $job->is_active ? 'available' : 'unavailable' }}">
                    {{-- Thumbnail & Badges Container --}}
                    <div class="service-thumb-wrapper">
                        @if($job->image)
                            <img src="{{ Storage::url($job->image) }}" alt="{{ $job->title }}" class="service-thumb" loading="lazy">
                        @else
                            <div class="service-thumb-placeholder">
                                <iconify-icon icon="material-symbols:design-services-outline"></iconify-icon>
                                <span>{{ $job->category->name ?? 'Skill Service' }}</span>
                            </div>
                        @endif

                        {{-- Floating Badges --}}
                        <div class="service-thumb-badges">
                            <span class="category-pill">
                                <iconify-icon icon="material-symbols:category-outline"></iconify-icon>
                                {{ $job->category->name ?? 'General' }}
                            </span>
                            <span class="status-pill {{ $job->is_active ? 'available' : 'unavailable' }}">
                                <span class="status-dot"></span>
                                {{ $job->is_active ? 'Available' : 'Unavailable' }}
                            </span>
                        </div>
                    </div>

                    {{-- Card Body --}}
                    <div class="service-card-body">
                        <h3 class="service-title" title="{{ $job->title }}">
                            <a href="{{ route('freelancer.services.show', $job->id) }}">{{ $job->title }}</a>
                        </h3>
                        
                        <p class="service-description">{{ $job->description }}</p>

                        {{-- Extra Meta Tags if any --}}
                        @if($job->video_link || $job->project_link)
                            <div class="service-meta-tags">
                                @if($job->video_link)
                                    <span class="service-meta-item" title="Tersedia Video Preview">
                                        <iconify-icon icon="material-symbols:play-circle-outline"></iconify-icon>
                                        Video
                                    </span>
                                @endif
                                @if($job->project_link)
                                    <a href="{{ $job->project_link }}" target="_blank" class="service-meta-item" title="Lihat Contoh Project">
                                        <iconify-icon icon="material-symbols:link"></iconify-icon>
                                        Portfolio
                                    </a>
                                @endif
                            </div>
                        @endif

                        {{-- Card Footer --}}
                        <div class="service-card-footer">
                            <div class="service-price-wrapper">
                                <span class="service-price-label">Mulai Dari</span>
                                <div class="service-price">Rp{{ number_format($job->starting_price, 0, ',', '.') }}</div>
                            </div>
                            
                            <div class="service-actions">
                                <a href="{{ route('freelancer.services.show', $job->id) }}" class="action-btn-view" title="Lihat Detail Jasa">
                                    <iconify-icon icon="material-symbols:visibility-outline"></iconify-icon>
                                    <span>View</span>
                                </a>
                                <a href="{{ route('freelancer.services.edit', $job->id) }}" class="action-btn-edit" title="Edit Jasa">
                                    <iconify-icon icon="material-symbols:edit-square-outline"></iconify-icon>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('freelancer.services.destroy', $job->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jasa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn-delete" title="Hapus Jasa">
                                        <iconify-icon icon="material-symbols:delete-outline"></iconify-icon>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <iconify-icon icon="material-symbols:work-outline"></iconify-icon>
                </div>
                <h3>Belum Ada Layanan / Jasa</h3>
                <p>Mulai tawarkan keahlian Anda kepada klien dengan menambahkan jasa pertama Anda.</p>
                <a href="{{ route('freelancer.services.create') }}" class="empty-state-btn">
                    <iconify-icon icon="material-symbols:add"></iconify-icon>
                    Tambah Jasa Sekarang
                </a>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Services page initialized');

    // Override the global search function for services
    window.performSearch = function(query) {
        searchServices(query);
    };

    window.searchOrders = function(query) {
        searchServices(query);
    };

    window.showAllOrders = function() {
        showAllServices();
    };
});

// Service-specific search function
function searchServices(query) {
    const cards = document.querySelectorAll('.service-card');
    let hasResults = false;

    cards.forEach(function(card) {
        const serviceName = (card.getAttribute('data-service') || '').toLowerCase();
        const title = (card.querySelector('.service-title')?.textContent || '').toLowerCase();
        const description = (card.querySelector('.service-description')?.textContent || '').toLowerCase();
        const price = (card.querySelector('.service-price')?.textContent || '').toLowerCase();
        const status = (card.getAttribute('data-status') || '').toLowerCase();

        const hasMatch = serviceName.includes(query.toLowerCase()) ||
                      title.includes(query.toLowerCase()) ||
                      description.includes(query.toLowerCase()) ||
                      price.includes(query.toLowerCase()) ||
                      status.includes(query.toLowerCase());

        if (hasMatch || query === '') {
            card.style.display = 'flex';
            hasResults = true;
        } else {
            card.style.display = 'none';
        }
    });

    showNoResultsMessage(!hasResults && query !== '');
}

function showNoResultsMessage(show) {
    let existingMessage = document.querySelector('.no-results');

    if (show && !existingMessage) {
        const noResultsDiv = document.createElement('div');
        noResultsDiv.className = 'no-results empty-state';
        noResultsDiv.innerHTML = `
            <div class="empty-state-icon">
                <iconify-icon icon="material-symbols:search-off"></iconify-icon>
            </div>
            <h3>Jasa tidak ditemukan</h3>
            <p>Coba gunakan kata kunci pencarian yang lain</p>
            <button onclick="showAllServices()" class="empty-state-btn" style="cursor: pointer;">
                <iconify-icon icon="material-symbols:clear"></iconify-icon>
                Reset Pencarian
            </button>
        `;
        const container = document.querySelector('.services-list');
        if (container) {
            container.appendChild(noResultsDiv);
        }
    } else if (!show && existingMessage) {
        existingMessage.remove();
    }
}

function showAllServices() {
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(function(card) {
        card.style.display = 'flex';
    });

    const searchInput = document.getElementById('globalSearch');
    if (searchInput) {
        searchInput.value = '';
    }

    const noResults = document.querySelector('.no-results');
    if (noResults) {
        noResults.remove();
    }
}

// Make functions globally available
window.searchServices = searchServices;
window.showAllServices = showAllServices;
</script>
@endsection
