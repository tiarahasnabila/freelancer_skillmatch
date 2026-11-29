{{-- 
    Halaman Detail Layanan (Freelancer)
    Menampilkan detail lengkap layanan/jasa yang dibuat oleh freelancer.
--}}
@extends('layouts.freelancer')

@section('title', 'Service Details - ' . $job->title)
@section('page-title', 'Service Details')

@section('content')
<style>
/* Back Navigation Button */
.back-nav-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-secondary, #64748b);
    text-decoration: none;
    font-size: 0.925rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding: 0.5rem 0.9rem;
    border-radius: 8px;
    background: var(--bg-primary, #ffffff);
    border: 1px solid var(--border-color, #e2e8f0);
    transition: all 0.2s ease;
    width: fit-content;
    box-shadow: var(--shadow-sm, 0 1px 2px rgba(0, 0, 0, 0.05));
}

.back-nav-btn:hover {
    color: var(--primary-color, #38C1B9);
    border-color: var(--primary-color, #38C1B9);
    transform: translateX(-3px);
    text-decoration: none;
}

.back-nav-btn iconify-icon {
    font-size: 1.25rem;
}

/* Detail Card Container */
.service-detail-container {
    background: var(--bg-primary, #ffffff);
    border-radius: 16px;
    border: 1px solid var(--border-color, #e2e8f0);
    box-shadow: var(--shadow-sm, 0 1px 3px rgba(0, 0, 0, 0.05));
    overflow: hidden;
    max-width: 950px;
    width: 100%;
    margin-bottom: 2rem;
}

/* Card Header */
.service-detail-header {
    background: var(--bg-secondary, #f8fafc);
    padding: 1.25rem 2rem;
    border-bottom: 1px solid var(--border-light, #f1f5f9);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.detail-header-title {
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--text-primary, #1e293b);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.detail-header-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.btn-action-edit {
    background: var(--primary-color, #38C1B9);
    color: #ffffff;
    border: none;
    padding: 0.55rem 1.1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 2px 6px rgba(56, 193, 185, 0.25);
}

.btn-action-edit:hover {
    background: var(--primary-hover, #2da89f);
    transform: translateY(-1px);
    color: #ffffff;
    text-decoration: none;
}

.btn-action-back {
    background: var(--bg-muted, #f1f5f9);
    color: var(--text-secondary, #64748b);
    border: 1px solid var(--border-color, #e2e8f0);
    padding: 0.55rem 1.1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-action-back:hover {
    background: var(--border-color, #e2e8f0);
    color: var(--text-primary, #1e293b);
    text-decoration: none;
}

/* Card Body */
.service-detail-body {
    padding: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1.75rem;
}

/* Status Banner */
.status-banner {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1.25rem;
    border-radius: 10px;
    font-size: 0.925rem;
    font-weight: 600;
}

.status-banner.active {
    background: rgba(16, 185, 129, 0.1);
    color: #047857;
    border: 1px solid rgba(16, 185, 129, 0.25);
}

.status-banner.inactive {
    background: rgba(239, 68, 68, 0.08);
    color: #b91c1c;
    border: 1px solid rgba(239, 68, 68, 0.25);
}

.status-banner iconify-icon {
    font-size: 1.4rem;
}

/* Media Grid (Image & Video) */
.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 1.5rem;
}

.media-box {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.media-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-secondary, #64748b);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.media-image-preview {
    width: 100%;
    max-height: 280px;
    object-fit: cover;
    border-radius: 12px;
    border: 1px solid var(--border-color, #e2e8f0);
    box-shadow: var(--shadow-sm, 0 1px 3px rgba(0, 0, 0, 0.05));
}

.media-video-container {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--border-color, #e2e8f0);
    box-shadow: var(--shadow-sm, 0 1px 3px rgba(0, 0, 0, 0.05));
    position: relative;
    padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
    height: 0;
}

.media-video-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.5rem;
    background: var(--bg-secondary, #f8fafc);
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid var(--border-light, #f1f5f9);
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
}

.info-label {
    font-size: 0.775rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted, #94a3b8);
}

.info-value {
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--text-primary, #1e293b);
}

.info-value-price {
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--primary-color, #38C1B9);
}

.category-tag {
    background: var(--bg-muted, #f1f5f9);
    color: var(--text-primary, #1e293b);
    padding: 0.3rem 0.75rem;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.85rem;
    font-weight: 600;
    border: 1px solid var(--border-color, #e2e8f0);
    width: fit-content;
}

.project-link-item {
    color: var(--primary-color, #38C1B9);
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    word-break: break-all;
}

.project-link-item:hover {
    text-decoration: underline;
}

/* Description Section */
.description-section {
    border-top: 1px solid var(--border-light, #f1f5f9);
    padding-top: 1.5rem;
}

.section-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-secondary, #64748b);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.75rem;
    display: block;
}

.description-content {
    font-size: 0.95rem;
    line-height: 1.7;
    color: var(--text-primary, #1e293b);
    background: var(--bg-primary, #ffffff);
    padding: 1.25rem;
    border-radius: 10px;
    border: 1px solid var(--border-light, #f1f5f9);
    white-space: pre-line;
}

/* Stats Section */
.stats-section {
    border-top: 1px solid var(--border-light, #f1f5f9);
    padding-top: 1.5rem;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.stat-box {
    background: var(--bg-secondary, #f8fafc);
    border: 1px solid var(--border-light, #f1f5f9);
    padding: 1.25rem;
    border-radius: 10px;
    text-align: center;
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary, #1e293b);
    line-height: 1.2;
}

.stat-label {
    font-size: 0.775rem;
    font-weight: 600;
    color: var(--text-muted, #94a3b8);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 0.35rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .service-detail-header {
        padding: 1.25rem 1.5rem;
    }

    .service-detail-body {
        padding: 1.5rem;
    }

    .detail-header-actions {
        width: 100%;
        justify-content: flex-start;
    }
}
</style>

{{-- Tombol Navigasi Kembali ke List --}}
<a href="{{ route('freelancer.services') }}" class="back-nav-btn">
    <iconify-icon icon="material-symbols:arrow-back-rounded"></iconify-icon>
    <span>Kembali ke Daftar Layanan</span>
</a>

<div class="service-detail-container">
    {{-- Card Header --}}
    <div class="service-detail-header">
        <h1 class="detail-header-title">
            <iconify-icon icon="material-symbols:design-services-outline" style="color: var(--primary-color, #38C1B9);"></iconify-icon>
            Service Details
        </h1>
        <div class="detail-header-actions">
            <a href="{{ route('freelancer.services') }}" class="btn-action-back">
                <iconify-icon icon="material-symbols:arrow-back"></iconify-icon>
                <span>Back to List</span>
            </a>
            <a href="{{ route('freelancer.services.edit', $job->id) }}" class="btn-action-edit">
                <iconify-icon icon="material-symbols:edit-square-outline"></iconify-icon>
                <span>Edit Service</span>
            </a>
        </div>
    </div>

    {{-- Content Body --}}
    <div class="service-detail-body">
        {{-- Status Banner (Diperbaiki dari duplikasi) --}}
        <div class="status-banner {{ $job->is_active ? 'active' : 'inactive' }}">
            <iconify-icon icon="{{ $job->is_active ? 'material-symbols:check-circle' : 'material-symbols:cancel' }}"></iconify-icon>
            <span>Status: {{ $job->is_active ? 'Active (Visible to Clients)' : 'Inactive (Hidden from Marketplace)' }}</span>
        </div>

        {{-- Cover Image & Video Section --}}
        @if($job->image || $job->video_link)
            <div class="media-grid">
                @if($job->image)
                    <div class="media-box">
                        <label class="media-label">Cover Image</label>
                        <img src="{{ Storage::url($job->image) }}" alt="{{ $job->title }}" class="media-image-preview">
                    </div>
                @endif

                @if($job->video_link)
                    <div class="media-box">
                        <label class="media-label">Video Preview</label>
                        <div class="media-video-container">
                            @php
                                $videoUrl = $job->video_link;
                                $embedUrl = $videoUrl;
                                if(str_contains($videoUrl, 'youtube.com/watch?v=')) {
                                    $videoId = explode('v=', $videoUrl)[1];
                                    $videoId = explode('&', $videoId)[0];
                                    $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                                } elseif(str_contains($videoUrl, 'youtu.be/')) {
                                    $videoId = explode('youtu.be/', $videoUrl)[1];
                                    $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                                }
                            @endphp
                            <iframe src="{{ $embedUrl }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Information Grid --}}
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Service Title</span>
                <span class="info-value">{{ $job->title }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">Category</span>
                <span class="category-tag">
                    <iconify-icon icon="material-symbols:category-outline"></iconify-icon>
                    {{ $job->category ? $job->category->name : 'Uncategorized' }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Starting Price</span>
                <span class="info-value-price">Rp{{ number_format($job->starting_price, 0, ',', '.') }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">Created At</span>
                <span class="info-value">{{ $job->created_at->format('d M Y, H:i') }}</span>
            </div>

            <div class="info-item">
                <span class="info-label">Last Updated</span>
                <span class="info-value">{{ $job->updated_at->format('d M Y, H:i') }}</span>
            </div>

            @if($job->project_link)
                <div class="info-item">
                    <span class="info-label">Project Example</span>
                    <a href="{{ $job->project_link }}" target="_blank" class="project-link-item">
                        <iconify-icon icon="material-symbols:open-in-new"></iconify-icon>
                        {{ $job->project_link }}
                    </a>
                </div>
            @endif
        </div>

        {{-- Description Section --}}
        <div class="description-section">
            <label class="section-label">Description</label>
            <div class="description-content">
                {{ $job->description }}
            </div>
        </div>

        {{-- Performance Stats --}}
        <div class="stats-section">
            <div class="stat-box">
                <div class="stat-number">{{ $job->offers()->count() }}</div>
                <div class="stat-label">Total Offers Received</div>
            </div>
        </div>
    </div>
</div>
@endsection
