@extends('layouts.app')

@section('title', 'Project Workspace & Milestones - SkillMatch')
@section('page-title', 'Project Workspace')

{{-- Dynamic dashboard route based on user role --}}
@section('dashboard-route', auth()->user()->role === 'client' ? route('client.dashboard') : route('freelancer.dashboard'))

{{-- Dynamic navigation based on user role --}}
@section('navigation')
    {{-- Dashboard navigation --}}
    <a href="{{ auth()->user()->role === 'client' ? route('client.dashboard') : route('freelancer.dashboard') }}"
       class="nav-item {{ request()->routeIs(auth()->user()->role . '.dashboard') ? 'active' : '' }}">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:dashboard"></iconify-icon>
        </div>
        <span class="nav-text">Dashboard</span>
    </a>

    {{-- Chat navigation --}}
    <a href="{{ auth()->user()->role === 'client' ? route('client.chat') : route('freelancer.chat') }}"
       class="nav-item {{ request()->routeIs(auth()->user()->role . '.chat*') ? 'active' : '' }}">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:chat"></iconify-icon>
        </div>
        <span class="nav-text">Chat</span>
        <span class="nav-badge" id="chat-badge" style="{{ ($unreadChatCount ?? 0) > 0 ? '' : 'display: none;' }}">{{ $unreadChatCount ?? 0 }}</span>
    </a>

    {{-- Role-specific navigation --}}
    @if(auth()->user()->role === 'client')
        <a href="{{ route('client.order') }}"
           class="nav-item {{ request()->routeIs('client.order*') ? 'active' : '' }}">
            <div class="nav-icon">
                <iconify-icon icon="material-symbols:receipt-long"></iconify-icon>
            </div>
            <span class="nav-text">Orders</span>
        </a>
    @else
        <a href="{{ route('freelancer.services') }}"
           class="nav-item {{ request()->routeIs('freelancer.services*') ? 'active' : '' }}">
            <div class="nav-icon">
                <iconify-icon icon="material-symbols:work"></iconify-icon>
            </div>
            <span class="nav-text">Service</span>
        </a>
    @endif
@endsection

@section('content')
@php
    $totalMilestones = $milestones->count();
    $doneMilestones = $milestones->whereIn('status', ['Done', 'approved'])->count();
    $inProgressMilestones = $milestones->where('status', 'Progress')->count();
    $startMilestones = $milestones->where('status', 'Start')->count();
    $revisionMilestones = $milestones->whereIn('status', ['revisi_request', 'Revision'])->count();
    $progressPercent = $totalMilestones > 0 ? round(($doneMilestones / $totalMilestones) * 100) : 0;

    $isFreelancer = auth()->user()->role === 'freelancer';
    $isClient = auth()->user()->role === 'client';
    $otherParty = $isFreelancer ? $offer->client : $offer->freelancer;

    $linkedOrder = $order ?? (\App\Models\Order::where('offer_id', $offer->id)->first());
    $paymentStatusLabel = 'Belum Dibayar';
    $paymentStatusClass = 'unpaid';
    if ($linkedOrder) {
        if ($linkedOrder->amount_paid >= $linkedOrder->amount && $linkedOrder->amount > 0) {
            $paymentStatusLabel = 'Lunas (Paid)';
            $paymentStatusClass = 'paid';
        } elseif ($linkedOrder->amount_paid > 0) {
            $paymentStatusLabel = 'DP Terbayar';
            $paymentStatusClass = 'dp';
        }
    }

    $deadlineDate = $offer->deadline ? \Carbon\Carbon::parse($offer->deadline) : null;
    $daysRemaining = null;
    $isOverdue = false;
    if ($deadlineDate) {
        $now = \Carbon\Carbon::now()->startOfDay();
        $target = $deadlineDate->copy()->startOfDay();
        $diff = $now->diffInDays($target, false);
        $daysRemaining = (int)$diff;
        $isOverdue = $daysRemaining < 0;
    }
@endphp

<div class="project-details-page">

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="alert-banner alert-success">
            <iconify-icon icon="material-symbols:check-circle"></iconify-icon>
            <span>{{ session('success') }}</span>
            <button type="button" class="close-alert-btn" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert-banner alert-danger">
            <iconify-icon icon="material-symbols:error"></iconify-icon>
            <span>{{ session('error') }}</span>
            <button type="button" class="close-alert-btn" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Top Action Navigation --}}
    <div class="workspace-top-bar">
        <div class="top-bar-left">
            <a href="{{ $isClient ? route('client.dashboard') : route('freelancer.dashboard') }}" class="back-link-btn">
                <iconify-icon icon="material-symbols:arrow-back-rounded"></iconify-icon>
                <span>Dashboard</span>
            </a>
            <span class="breadcrumb-separator">/</span>
            <span class="breadcrumb-current">Project Offer #{{ $offer->id }}</span>
        </div>

        <div class="top-bar-right">
            @if($isClient)
                <a href="{{ route('client.order') }}" class="btn-secondary-shortcut">
                    <iconify-icon icon="material-symbols:receipt-long-outline"></iconify-icon>
                    <span>Daftar Order</span>
                </a>
            @endif
            {{-- Shortcut Chat Button --}}
            <a href="{{ $isClient ? route('client.chat') : route('freelancer.chat') }}" class="btn-chat-shortcut">
                <iconify-icon icon="material-symbols:chat-outline"></iconify-icon>
                <span>Chat {{ $isFreelancer ? 'Klien' : 'Freelancer' }}</span>
            </a>
        </div>
    </div>

    {{-- Project Hero Header Card --}}
    <div class="project-hero-card">
        <div class="hero-main-content">
            <div class="hero-badge-row">
                <span class="badge-tag role-tag">
                    <iconify-icon icon="{{ $isFreelancer ? 'material-symbols:badge-outline' : 'material-symbols:person-outline' }}"></iconify-icon>
                    <span>Workspace {{ $isFreelancer ? 'Freelancer' : 'Klien' }}</span>
                </span>
                <span class="badge-tag status-tag status-{{ strtolower($offer->status ?? 'pending') }}">
                    <span class="status-dot-mini"></span>
                    <span>Status Proyek: {{ ucfirst($offer->status ?? 'Pending') }}</span>
                </span>
                @if(optional($offer->job)->category)
                    <span class="badge-tag category-tag">
                        <iconify-icon icon="material-symbols:sell-outline"></iconify-icon>
                        <span>{{ $offer->job->category->name }}</span>
                    </span>
                @endif
            </div>

            <h1 class="project-hero-title">{{ $offer->title }}</h1>

            <div class="hero-meta-grid">
                {{-- Client / Freelancer Card --}}
                <div class="meta-card">
                    <div class="profile-avatar-circle">
                        {{ strtoupper(substr($otherParty->name ?? ($isFreelancer ? 'K' : 'F'), 0, 1)) }}
                    </div>
                    <div class="meta-card-text">
                        <span class="meta-label">{{ $isFreelancer ? 'Klien' : 'Freelancer' }}</span>
                        <strong class="meta-val">{{ $otherParty->name ?? 'Pengguna' }}</strong>
                    </div>
                </div>

                {{-- Date Created --}}
                <div class="meta-card">
                    <div class="meta-icon-box">
                        <iconify-icon icon="material-symbols:calendar-month-outline"></iconify-icon>
                    </div>
                    <div class="meta-card-text">
                        <span class="meta-label">Mulai Proyek</span>
                        <strong class="meta-val">{{ $offer->created_at->format('d M Y') }}</strong>
                    </div>
                </div>

                {{-- Deadline --}}
                <div class="meta-card {{ $isOverdue ? 'meta-card-danger' : '' }}">
                    <div class="meta-icon-box {{ $isOverdue ? 'icon-danger' : '' }}">
                        <iconify-icon icon="material-symbols:schedule-outline"></iconify-icon>
                    </div>
                    <div class="meta-card-text">
                        <div class="meta-label-row">
                            <span class="meta-label">Batas Waktu</span>
                            @if($deadlineDate)
                                <span class="deadline-pill {{ $isOverdue ? 'overdue' : '' }}">
                                    @if($isOverdue)
                                        Lewat {{ abs($daysRemaining) }} hari
                                    @elseif($daysRemaining === 0)
                                        Hari ini
                                    @else
                                        Sisa {{ $daysRemaining }} hari
                                    @endif
                                </span>
                            @endif
                        </div>
                        <strong class="meta-val">
                            {{ $deadlineDate ? $deadlineDate->format('d M Y') : 'Fleksibel' }}
                        </strong>
                    </div>
                </div>

                {{-- Revisions --}}
                <div class="meta-card">
                    <div class="meta-icon-box">
                        <iconify-icon icon="material-symbols:published-with-changes"></iconify-icon>
                    </div>
                    <div class="meta-card-text">
                        <span class="meta-label">Batas Revisi</span>
                        <strong class="meta-val">{{ $offer->revision ?? 0 }}x Revisi</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Project Value Highlight Card --}}
        <div class="hero-price-card">
            <span class="price-header-label">Nilai Kontrak Proyek</span>
            <div class="price-big-number">
                <span class="currency-prefix">Rp</span>{{ number_format($offer->final_price, 0, ',', '.') }}
            </div>
            <div class="price-status-pill">
                <iconify-icon icon="material-symbols:verified-outline"></iconify-icon>
                <span>{{ $offer->status === 'accepted' ? 'Terkonfirmasi' : ucfirst($offer->status ?? 'Aktif') }}</span>
            </div>
        </div>
    </div>

    {{-- Progress KPI & Visual Bar Card --}}
    <div class="progress-kpi-card">
        <div class="progress-bar-header">
            <div class="progress-bar-title-group">
                <div class="icon-pulse-wrapper">
                    <iconify-icon icon="material-symbols:trending-up-rounded"></iconify-icon>
                </div>
                <div>
                    <h3 class="progress-card-title">Progres Pengerjaan Proyek</h3>
                    <p class="progress-card-subtitle" id="progress-subtitle">
                        {{ $doneMilestones }} dari {{ $totalMilestones }} tahapan berhasil diselesaikan
                    </p>
                </div>
            </div>
            <div class="progress-percent-badge" id="progress-percent-display">
                {{ $progressPercent }}%
            </div>
        </div>

        <div class="progress-track-wrapper">
            <div class="progress-bar-fill" id="progress-bar-element" style="width: {{ $progressPercent }}%;">
                <span class="progress-bar-shimmer"></span>
            </div>
        </div>

        {{-- 4 Stat Metric Badges --}}
        <div class="kpi-metric-grid">
            <div class="kpi-metric-item">
                <div class="kpi-icon-box bg-slate">
                    <iconify-icon icon="material-symbols:flag-outline"></iconify-icon>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Total Tahapan</span>
                    <strong class="kpi-value" id="kpi-total">{{ $totalMilestones }}</strong>
                </div>
            </div>

            <div class="kpi-metric-item">
                <div class="kpi-icon-box bg-cyan">
                    <iconify-icon icon="material-symbols:hourglass-top-rounded"></iconify-icon>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Sedang Berjalan</span>
                    <strong class="kpi-value" id="kpi-progress">{{ $inProgressMilestones }}</strong>
                </div>
            </div>

            <div class="kpi-metric-item">
                <div class="kpi-icon-box bg-emerald">
                    <iconify-icon icon="material-symbols:task-alt-rounded"></iconify-icon>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Selesai</span>
                    <strong class="kpi-value" id="kpi-done">{{ $doneMilestones }}</strong>
                </div>
            </div>

            <div class="kpi-metric-item">
                <div class="kpi-icon-box bg-amber">
                    <iconify-icon icon="material-symbols:pending-actions-rounded"></iconify-icon>
                </div>
                <div class="kpi-content">
                    <span class="kpi-label">Draft / Revisi</span>
                    <strong class="kpi-value" id="kpi-revision">{{ $startMilestones + $revisionMilestones }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Two-Column Layout Grid --}}
    <div class="project-content-grid {{ $isFreelancer ? 'grid-freelancer' : 'grid-client' }}">

        {{-- Left Column: Project Details, Contract Summary & Add Milestone Form --}}
        <div class="project-left-column">

            {{-- Project Description Card --}}
            <div class="content-panel-card">
                <div class="panel-header">
                    <div class="panel-header-icon bg-primary-soft">
                        <iconify-icon icon="material-symbols:description-outline"></iconify-icon>
                    </div>
                    <div>
                        <h3 class="panel-title">Deskripsi Proyek & Kebutuhan</h3>
                        <p class="panel-subtitle">Rincian ruang lingkup pekerjaan yang disepakati.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="project-description-box">
                        {!! nl2br(e($offer->description ?: 'Tidak ada deskripsi tambahan.')) !!}
                    </div>

                    {{-- Output / Deliverables Chips --}}
                    @if($offer->output)
                        <div class="deliverables-section">
                            <h4 class="deliverables-heading">
                                <iconify-icon icon="material-symbols:inventory-2-outline"></iconify-icon>
                                <span>Output / Deliverables yang Diharapkan:</span>
                            </h4>
                            <div class="deliverables-tag-list">
                                @foreach(explode(',', $offer->output) as $outputItem)
                                    @if(trim($outputItem))
                                        <div class="deliverable-chip">
                                            <iconify-icon icon="material-symbols:check-circle-rounded"></iconify-icon>
                                            <span>{{ trim($outputItem) }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Contract & Payment Summary Card --}}
            <div class="content-panel-card">
                <div class="panel-header">
                    <div class="panel-header-icon bg-primary-soft">
                        <iconify-icon icon="material-symbols:receipt-long-outline"></iconify-icon>
                    </div>
                    <div>
                        <h3 class="panel-title">Ringkasan Kontrak</h3>
                        <p class="panel-subtitle">Informasi penawaran dan status pembayaran.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="summary-list">
                        <div class="summary-row">
                            <span class="summary-label">ID Penawaran</span>
                            <strong class="summary-val">#{{ $offer->id }}</strong>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Layanan Jasa</span>
                            <strong class="summary-val">{{ $offer->job->title ?? $offer->title }}</strong>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Status Pembayaran</span>
                            <span class="summary-pay-badge pay-{{ $paymentStatusClass }}">{{ $paymentStatusLabel }}</span>
                        </div>
                        @if($linkedOrder)
                            <div class="summary-row">
                                <span class="summary-label">Nominal Terbayar</span>
                                <strong class="summary-val text-primary">Rp{{ number_format($linkedOrder->amount_paid ?? 0, 0, ',', '.') }}</strong>
                            </div>
                        @endif
                        <div class="summary-row">
                            <span class="summary-label">Total Nilai Kontrak</span>
                            <strong class="summary-val">Rp{{ number_format($offer->final_price, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Tambah Milestone (Khusus Freelancer) --}}
            @if($isFreelancer)
            <div class="content-panel-card add-milestone-panel">
                <div class="panel-header">
                    <div class="panel-header-icon bg-primary-soft">
                        <iconify-icon icon="material-symbols:add-task-rounded"></iconify-icon>
                    </div>
                    <div>
                        <h3 class="panel-title">Tambah Tahapan Milestone</h3>
                        <p class="panel-subtitle">Bagi pekerjaan ke beberapa tahapan agar progres terpantau rapi oleh klien.</p>
                    </div>
                </div>

                <div class="panel-body">
                    {{-- Quick Template Suggestion Chips --}}
                    <div class="quick-chips-wrapper">
                        <span class="quick-chips-label">Saran Cepat:</span>
                        <div class="quick-chips-container">
                            <button type="button" class="quick-chip-btn" onclick="fillMilestoneTitle('Riset, Moodboard & Konsep Desain')">🎨 Riset & Konsep</button>
                            <button type="button" class="quick-chip-btn" onclick="fillMilestoneTitle('UI/UX Wireframing & Prototyping')">📐 Wireframe & Prototype</button>
                            <button type="button" class="quick-chip-btn" onclick="fillMilestoneTitle('Slicing Frontend & Responsive Design')">💻 Slicing Frontend</button>
                            <button type="button" class="quick-chip-btn" onclick="fillMilestoneTitle('Integrasi Backend, Database & API')">⚙️ Backend & API</button>
                            <button type="button" class="quick-chip-btn" onclick="fillMilestoneTitle('Testing, Quality Assurance & Bug Fix')">🧪 Testing & Bug Fix</button>
                            <button type="button" class="quick-chip-btn" onclick="fillMilestoneTitle('Final Deployment & Serah Terima Aset')">🚀 Serah Terima Final</button>
                        </div>
                    </div>

                    <form action="{{ route('milestones.store', $offer->id) }}" method="POST" class="add-milestone-form" id="create-milestone-form">
                        @csrf
                        <div class="form-group">
                            <label for="milestone-title-input" class="form-label">
                                Judul Milestone <span class="required-star">*</span>
                            </label>
                            <div class="input-with-icon">
                                <iconify-icon icon="material-symbols:edit-note-rounded" class="input-icon"></iconify-icon>
                                <input type="text"
                                       id="milestone-title-input"
                                       name="title"
                                       placeholder="Contoh: Slicing UI Halaman Utama & Dashboard"
                                       required
                                       class="form-control">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="milestone-desc-input" class="form-label">
                                Rincian Pekerjaan / Checklist Milestone <span class="required-star">*</span>
                            </label>
                            <textarea id="milestone-desc-input"
                                      name="description"
                                      rows="4"
                                      placeholder="Tuliskan apa saja yang akan diselesaikan pada tahap ini..."
                                      required
                                      class="form-control form-textarea"></textarea>
                        </div>

                        <div class="form-footer-actions">
                            <button type="submit" class="btn btn-primary submit-milestone-btn">
                                <iconify-icon icon="material-symbols:add-circle-rounded"></iconify-icon>
                                <span>Simpan Tahapan Baru</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- Client Action Pending --}}
            @if($isClient && $offer->status === 'pending')
            <div class="content-panel-card pending-action-card">
                <div class="panel-header">
                    <div class="panel-header-icon bg-amber-soft">
                        <iconify-icon icon="material-symbols:approval-rounded"></iconify-icon>
                    </div>
                    <div>
                        <h3 class="panel-title">Penawaran Menunggu Konfirmasi Anda</h3>
                        <p class="panel-subtitle">Silakan terima tawaran ini untuk memulai kolaborasi dengan freelancer.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="action-btn-row">
                        <form action="{{ route('offers.accept', $offer->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success" onclick="return confirm('Apakah Anda yakin ingin menerima penawaran ini?')">
                                <iconify-icon icon="material-symbols:check-circle-rounded"></iconify-icon>
                                <span>Terima Penawaran</span>
                            </button>
                        </form>
                        <form action="{{ route('offers.reject', $offer->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menolak penawaran ini?')">
                                <iconify-icon icon="material-symbols:cancel-rounded"></iconify-icon>
                                <span>Tolak Penawaran</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column: Interactive Milestone Timeline & Board --}}
        <div class="project-right-column">
            <div class="content-panel-card milestone-board-card">
                <div class="panel-header">
                    <div class="panel-header-title-group">
                        <div class="panel-header-icon bg-primary-soft">
                            <iconify-icon icon="material-symbols:timeline-rounded"></iconify-icon>
                        </div>
                        <div>
                            <h3 class="panel-title">Daftar Tahapan Proyek</h3>
                            <p class="panel-subtitle">Pantau dan update status pekerjaan secara real-time.</p>
                        </div>
                    </div>
                    <span class="milestone-counter-pill" id="milestone-badge-pill">
                        {{ $doneMilestones }}/{{ $totalMilestones }} Selesai
                    </span>
                </div>

                <div class="panel-body p-0">
                    <div class="milestones-timeline-container" id="milestones-container">
                        @forelse($milestones as $index => $milestone)
                            @php
                                $statusClass = match(strtolower($milestone->status)) {
                                    'done' => 'milestone-done',
                                    'progress' => 'milestone-progress',
                                    'start' => 'milestone-start',
                                    'revision', 'revisi_request' => 'milestone-revision',
                                    'approved' => 'milestone-approved',
                                    default => 'milestone-start',
                                };

                                $statusLabel = match(strtolower($milestone->status)) {
                                    'done' => 'Selesai',
                                    'progress' => 'Sedang Dikerjakan',
                                    'start' => 'Belum Dimulai',
                                    'revision', 'revisi_request' => 'Perlu Revisi',
                                    'approved' => 'Disetujui',
                                    default => ucfirst($milestone->status),
                                };

                                $statusIcon = match(strtolower($milestone->status)) {
                                    'done' => 'material-symbols:check-circle-rounded',
                                    'progress' => 'material-symbols:pending-rounded',
                                    'start' => 'material-symbols:circle-outline',
                                    'revision', 'revisi_request' => 'material-symbols:error-rounded',
                                    'approved' => 'material-symbols:verified-rounded',
                                    default => 'material-symbols:circle-outline',
                                };
                            @endphp

                            <div class="milestone-card-item {{ $statusClass }}" id="milestone-card-{{ $milestone->id }}" data-id="{{ $milestone->id }}" data-status="{{ $milestone->status }}">
                                {{-- Timeline Step Indicator --}}
                                <div class="timeline-step-indicator">
                                    <div class="step-circle">
                                        <iconify-icon icon="{{ $statusIcon }}"></iconify-icon>
                                    </div>
                                    @if(!$loop->last)
                                        <div class="step-line"></div>
                                    @endif
                                </div>

                                {{-- Milestone Content Body --}}
                                <div class="milestone-card-content">
                                    <div class="milestone-card-top">
                                        <div class="milestone-title-area">
                                            <span class="milestone-step-number">Langkah {{ $index + 1 }}</span>
                                            <h4 class="milestone-card-heading">{{ $milestone->title }}</h4>
                                        </div>
                                        <span class="milestone-pill-badge badge-{{ strtolower($milestone->status) }}" id="badge-status-{{ $milestone->id }}">
                                            <iconify-icon icon="{{ $statusIcon }}"></iconify-icon>
                                            <span>{{ $statusLabel }}</span>
                                        </span>
                                    </div>

                                    @if($milestone->description)
                                        <div class="milestone-card-desc">
                                            {!! nl2br(e($milestone->description)) !!}
                                        </div>
                                    @endif

                                    {{-- Time Stamp & Actions --}}
                                    <div class="milestone-card-footer">
                                        <div class="milestone-timestamps">
                                            @if($milestone->start_time)
                                                <span class="timestamp-item">
                                                    <iconify-icon icon="material-symbols:play-circle-outline"></iconify-icon>
                                                    <span>Mulai: {{ \Carbon\Carbon::parse($milestone->start_time)->format('d M Y') }}</span>
                                                </span>
                                            @endif
                                            @if($milestone->completed_at)
                                                <span class="timestamp-item timestamp-completed">
                                                    <iconify-icon icon="material-symbols:task-alt"></iconify-icon>
                                                    <span>Selesai: {{ \Carbon\Carbon::parse($milestone->completed_at)->format('d M Y, H:i') }}</span>
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Freelancer Interactive Quick Action Buttons --}}
                                        @if($isFreelancer)
                                            <div class="milestone-actions-group" id="actions-group-{{ $milestone->id }}">
                                                @if(strtolower($milestone->status) === 'start')
                                                    <button type="button"
                                                            class="action-btn btn-start"
                                                            onclick="updateMilestoneStatus({{ $milestone->id }}, 'Progress')"
                                                            title="Mulai pengerjaan tahapan ini">
                                                        <iconify-icon icon="material-symbols:play-arrow-rounded"></iconify-icon>
                                                        <span>Mulai Kerjakan</span>
                                                    </button>
                                                    <button type="button"
                                                            class="action-btn btn-delete"
                                                            onclick="deleteMilestoneItem({{ $milestone->id }})"
                                                            title="Hapus tahapan ini">
                                                        <iconify-icon icon="material-symbols:delete-outline-rounded"></iconify-icon>
                                                    </button>
                                                @elseif(strtolower($milestone->status) === 'progress')
                                                    <button type="button"
                                                            class="action-btn btn-done"
                                                            onclick="updateMilestoneStatus({{ $milestone->id }}, 'Done')"
                                                            title="Tandai tahapan ini telah rampung">
                                                        <iconify-icon icon="material-symbols:check-circle-rounded"></iconify-icon>
                                                        <span>Tandai Selesai</span>
                                                    </button>
                                                @elseif(in_array(strtolower($milestone->status), ['revision', 'revisi_request']))
                                                    <button type="button"
                                                            class="action-btn btn-start"
                                                            onclick="updateMilestoneStatus({{ $milestone->id }}, 'Progress')"
                                                            title="Kerjakan revisi kembali">
                                                        <iconify-icon icon="material-symbols:restart-alt-rounded"></iconify-icon>
                                                        <span>Kerjakan Ulang</span>
                                                    </button>
                                                @elseif(strtolower($milestone->status) === 'done')
                                                    <span class="completed-check-tag">
                                                        <iconify-icon icon="material-symbols:verified-rounded"></iconify-icon>
                                                        <span>Selesai Dikerjakan</span>
                                                    </span>
                                                @endif
                                            </div>
                                        @elseif($isClient)
                                            {{-- Client Approval / Revision Action Buttons --}}
                                            @if(strtolower($milestone->status) === 'done')
                                                <div class="milestone-actions-group" id="actions-group-{{ $milestone->id }}">
                                                    <button type="button"
                                                            class="action-btn btn-approve"
                                                            onclick="updateMilestoneStatus({{ $milestone->id }}, 'approved')">
                                                        <iconify-icon icon="material-symbols:check-rounded"></iconify-icon>
                                                        <span>Setujui</span>
                                                    </button>
                                                    <button type="button"
                                                            class="action-btn btn-request-revision"
                                                            onclick="updateMilestoneStatus({{ $milestone->id }}, 'revisi_request')">
                                                        <iconify-icon icon="material-symbols:edit-note-rounded"></iconify-icon>
                                                        <span>Minta Revisi</span>
                                                    </button>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-milestones-box">
                                <div class="empty-icon-circle">
                                    <iconify-icon icon="material-symbols:checklist-rtl-rounded"></iconify-icon>
                                </div>
                                <h4 class="empty-title">Belum Ada Milestone</h4>
                                <p class="empty-text">
                                    @if($isFreelancer)
                                        Mulai tambahkan tahapan pengerjaan proyek pertama Anda menggunakan formulir di samping kiri!
                                    @else
                                        Freelancer belum menambahkan tahapan milestone untuk proyek ini.
                                    @endif
                                </p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Milestone Status Legend --}}
                    <div class="milestone-legend-bar">
                        <span class="legend-header-title">Petunjuk Status:</span>
                        <div class="legend-list">
                            <span class="legend-chip"><span class="legend-dot dot-start"></span> Belum Dimulai</span>
                            <span class="legend-chip"><span class="legend-dot dot-progress"></span> Sedang Dikerjakan</span>
                            <span class="legend-chip"><span class="legend-dot dot-done"></span> Selesai</span>
                            <span class="legend-chip"><span class="legend-dot dot-revision"></span> Perlu Revisi</span>
                            <span class="legend-chip"><span class="legend-dot dot-approved"></span> Disetujui</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- Toast Feedback Element --}}
<div id="milestone-toast-container"></div>
@endsection

@push('styles')
<style>
/* ===================================================
   PROJECT WORKSPACE & MILESTONE STYLING (DARK & LIGHT)
   =================================================== */

.project-details-page {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 0 3rem;
    color: var(--text-primary);
}

/* Alert Banner */
.alert-banner {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    border-radius: 12px;
    margin-bottom: 1.25rem;
    font-weight: 500;
    font-size: 0.92rem;
    box-shadow: var(--shadow-sm);
}

.alert-success {
    background: rgba(16, 185, 129, 0.12);
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: #10b981;
}

.alert-danger {
    background: rgba(239, 68, 68, 0.12);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #ef4444;
}

.close-alert-btn {
    margin-left: auto;
    background: none;
    border: none;
    font-size: 1.3rem;
    cursor: pointer;
    color: inherit;
    opacity: 0.7;
}

/* Workspace Top Bar */
.workspace-top-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.top-bar-left {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    font-size: 0.9rem;
}

.top-bar-right {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    flex-wrap: wrap;
}

.back-link-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 600;
    padding: 0.45rem 0.9rem;
    border-radius: 999px;
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    transition: all 0.2s ease;
}

.back-link-btn:hover {
    color: var(--primary-color);
    border-color: var(--primary-color);
    transform: translateX(-2px);
}

.breadcrumb-separator {
    color: var(--text-muted);
}

.breadcrumb-current {
    color: var(--text-secondary);
    font-weight: 600;
}

.btn-secondary-shortcut {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-secondary-shortcut:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.btn-chat-shortcut {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.5rem 1.1rem;
    border-radius: 10px;
    background: linear-gradient(135deg, #38C1B9, #2a9d95);
    border: none;
    color: #ffffff;
    font-weight: 700;
    font-size: 0.85rem;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(56, 193, 185, 0.25);
    transition: all 0.2s ease;
}

.btn-chat-shortcut:hover {
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(56, 193, 185, 0.35);
    transform: translateY(-1px);
}

/* Project Hero Card */
.project-hero-card {
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    border-radius: 18px;
    padding: 1.65rem 1.75rem;
    box-shadow: var(--shadow-sm);
    display: grid;
    grid-template-columns: 1fr 240px;
    align-items: stretch;
    gap: 1.5rem;
    margin-bottom: 1.25rem;
    position: relative;
    overflow: hidden;
}

.project-hero-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), #6366f1);
}

.hero-main-content {
    min-width: 0;
}

.hero-badge-row {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 0.65rem;
    flex-wrap: wrap;
}

.badge-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.76rem;
    font-weight: 700;
    padding: 0.3rem 0.75rem;
    border-radius: 999px;
}

.role-tag {
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    border: 1px solid rgba(56, 193, 185, 0.25);
}

.category-tag {
    background: rgba(99, 102, 241, 0.12);
    color: #6366f1;
    border: 1px solid rgba(99, 102, 241, 0.25);
    text-transform: capitalize;
}

.status-tag {
    background: var(--bg-muted);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
}

.status-tag.status-accepted,
.status-tag.status-active {
    background: rgba(16, 185, 129, 0.12);
    color: #10b981;
    border-color: rgba(16, 185, 129, 0.25);
}

.status-tag.status-pending {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
    border-color: rgba(245, 158, 11, 0.25);
}

.status-dot-mini {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.project-hero-title {
    font-size: 1.55rem;
    font-weight: 800;
    line-height: 1.25;
    color: var(--text-primary);
    margin: 0 0 1.15rem;
}

.hero-meta-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.85rem;
}

.meta-card {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.7rem 0.85rem;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    min-width: 0;
}

.meta-card-danger {
    border-color: rgba(239, 68, 68, 0.35);
    background: rgba(239, 68, 68, 0.04);
}

.profile-avatar-circle,
.meta-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.profile-avatar-circle {
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), #6366f1);
    color: white;
    font-weight: 800;
    font-size: 0.9rem;
    box-shadow: 0 2px 6px rgba(56, 193, 185, 0.25);
}

.meta-icon-box {
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    font-size: 1.2rem;
}

.meta-icon-box.icon-danger {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
}

.meta-card-text {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
    min-width: 0;
    flex: 1;
}

.meta-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.35rem;
    flex-wrap: wrap;
}

.meta-label {
    font-size: 0.68rem;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    font-weight: 700;
}

.meta-val {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.deadline-pill {
    display: inline-block;
    padding: 0.1rem 0.45rem;
    border-radius: 999px;
    font-size: 0.65rem;
    font-weight: 700;
    background: rgba(16, 185, 129, 0.14);
    color: #10b981;
    white-space: nowrap;
}

.deadline-pill.overdue {
    background: rgba(239, 68, 68, 0.15);
    color: #ef4444;
}

/* Price Highlight Card */
.hero-price-card {
    background: linear-gradient(135deg, rgba(56, 193, 185, 0.1), rgba(99, 102, 241, 0.1));
    border: 1px solid rgba(56, 193, 185, 0.3);
    border-radius: 14px;
    padding: 1.25rem 1.35rem;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.price-header-label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-secondary);
    font-weight: 700;
    margin-bottom: 0.35rem;
}

.price-big-number {
    font-size: 1.65rem;
    font-weight: 800;
    color: var(--primary-color);
    line-height: 1.15;
    margin-bottom: 0.55rem;
}

.price-big-number .currency-prefix {
    font-size: 1rem;
    font-weight: 700;
    margin-right: 2px;
}

.price-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    background: rgba(16, 185, 129, 0.15);
    color: #10b981;
}

/* Progress KPI & Visual Bar Card */
.progress-kpi-card {
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    border-radius: 18px;
    padding: 1.35rem 1.75rem;
    box-shadow: var(--shadow-sm);
    margin-bottom: 1.5rem;
}

.progress-bar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.75rem;
}

.progress-bar-title-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.icon-pulse-wrapper {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
}

.progress-card-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0 0 0.1rem;
}

.progress-card-subtitle {
    font-size: 0.82rem;
    color: var(--text-secondary);
    margin: 0;
}

.progress-percent-badge {
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--primary-color);
    background: rgba(56, 193, 185, 0.12);
    padding: 0.25rem 0.75rem;
    border-radius: 10px;
}

.progress-track-wrapper {
    height: 10px;
    background: var(--bg-muted);
    border-radius: 999px;
    overflow: hidden;
    position: relative;
    margin-bottom: 1.25rem;
    border: 1px solid var(--border-color);
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary-color), #6366f1);
    border-radius: 999px;
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.progress-bar-shimmer {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
    animation: shimmer 2.5s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.kpi-metric-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.85rem;
}

.kpi-metric-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.8rem 1rem;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.kpi-metric-item:hover {
    transform: translateY(-2px);
    border-color: var(--primary-color);
}

.kpi-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.kpi-icon-box.bg-slate { background: rgba(100, 116, 139, 0.14); color: #64748b; }
.kpi-icon-box.bg-cyan { background: rgba(56, 193, 185, 0.15); color: var(--primary-color); }
.kpi-icon-box.bg-emerald { background: rgba(16, 185, 129, 0.15); color: #10b981; }
.kpi-icon-box.bg-amber { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }

.kpi-content {
    display: flex;
    flex-direction: column;
}

.kpi-label {
    font-size: 0.72rem;
    color: var(--text-muted);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.kpi-value {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.2;
}

/* Two-Column Grid */
.project-content-grid {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 1.5rem;
    align-items: start;
}

.project-content-grid.grid-freelancer {
    grid-template-columns: 420px 1fr;
}

/* Content Panel Cards */
.content-panel-card {
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    border-radius: 18px;
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    margin-bottom: 1.5rem;
}

.content-panel-card:last-child {
    margin-bottom: 0;
}

.panel-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: 1.15rem;
}

.panel-header-title-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.panel-header-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--bg-muted);
    color: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.panel-header-icon.bg-primary-soft {
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
}

.panel-header-icon.bg-amber-soft {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.panel-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0;
}

.panel-subtitle {
    font-size: 0.8rem;
    color: var(--text-secondary);
    margin: 0.15rem 0 0;
}

/* Project Description & Contract Summary */
.project-description-box {
    font-size: 0.9rem;
    line-height: 1.65;
    color: var(--text-secondary);
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1rem 1.15rem;
}

.deliverables-section {
    margin-top: 1rem;
    padding: 1rem 1.15rem;
    background: var(--bg-secondary);
    border-radius: 12px;
    border: 1px solid var(--border-color);
}

.deliverables-heading {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 0.65rem;
}

.deliverables-tag-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.deliverable-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    padding: 0.3rem 0.7rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--text-primary);
}

.deliverable-chip iconify-icon {
    color: #10b981;
    font-size: 0.95rem;
}

.summary-list {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}

.summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding-bottom: 0.65rem;
    border-bottom: 1px dashed var(--border-color);
    font-size: 0.86rem;
}

.summary-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.summary-label {
    color: var(--text-secondary);
    font-weight: 500;
}

.summary-val {
    color: var(--text-primary);
    font-weight: 700;
    text-align: right;
}

.summary-val.text-primary {
    color: var(--primary-color);
}

.summary-pay-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.65rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
}

.summary-pay-badge.pay-paid { background: rgba(16, 185, 129, 0.14); color: #10b981; }
.summary-pay-badge.pay-dp { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
.summary-pay-badge.pay-unpaid { background: rgba(239, 68, 68, 0.14); color: #ef4444; }

/* Add Milestone Form */
.quick-chips-wrapper {
    margin-bottom: 1.15rem;
}

.quick-chips-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 0.45rem;
}

.quick-chips-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
}

.quick-chip-btn {
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    color: var(--text-secondary);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.35rem 0.65rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.quick-chip-btn:hover {
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    border-color: var(--primary-color);
}

.form-group {
    margin-bottom: 1.1rem;
}

.form-label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.4rem;
}

.required-star {
    color: #ef4444;
}

.input-with-icon {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 0.9rem;
    color: var(--text-muted);
    font-size: 1.15rem;
    pointer-events: none;
}

.form-control {
    width: 100%;
    padding: 0.7rem 0.9rem 0.7rem 2.65rem;
    background: var(--bg-secondary);
    border: 1.5px solid var(--border-color);
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.88rem;
    color: var(--text-primary);
    transition: all 0.2s ease;
}

.form-textarea {
    padding: 0.75rem 0.9rem;
    resize: vertical;
    min-height: 95px;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    background: var(--bg-primary);
    box-shadow: 0 0 0 3px rgba(56, 193, 185, 0.12);
}

.form-footer-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 0.75rem;
}

.submit-milestone-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.7rem 1.35rem;
    font-size: 0.88rem;
    font-weight: 700;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(56, 193, 185, 0.25);
}

/* Milestone Board & Timeline Items */
.milestone-board-card {
    padding: 0;
    overflow: hidden;
}

.milestone-board-card .panel-header {
    justify-content: space-between;
    padding: 1.35rem 1.5rem;
    margin-bottom: 0;
}

.milestone-counter-pill {
    padding: 0.3rem 0.8rem;
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    border: 1px solid rgba(56, 193, 185, 0.25);
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    white-space: nowrap;
}

.milestones-timeline-container {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.15rem;
}

.milestone-card-item {
    display: flex;
    gap: 1rem;
    position: relative;
}

.timeline-step-indicator {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
    width: 34px;
}

.step-circle {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    background: var(--bg-secondary);
    border: 2px solid var(--border-color);
    color: var(--text-muted);
    z-index: 2;
    transition: all 0.3s ease;
}

.step-line {
    width: 2px;
    flex: 1;
    background: var(--border-color);
    margin: 6px 0 -10px;
}

/* Status variants for step circles */
.milestone-card-item.milestone-done .step-circle,
.milestone-card-item.milestone-approved .step-circle {
    background: #10b981;
    border-color: #10b981;
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.18);
}

.milestone-card-item.milestone-done .step-line,
.milestone-card-item.milestone-approved .step-line {
    background: #10b981;
}

.milestone-card-item.milestone-progress .step-circle {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(56, 193, 185, 0.22);
    animation: beaconPulse 2s infinite;
}

@keyframes beaconPulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(56, 193, 185, 0.35); }
    50% { box-shadow: 0 0 0 7px rgba(56, 193, 185, 0.05); }
}

.milestone-card-item.milestone-revision .step-circle {
    background: #ef4444;
    border-color: #ef4444;
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.18);
}

.milestone-card-content {
    flex: 1;
    min-width: 0;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    border-left: 4px solid var(--border-color);
    border-radius: 14px;
    padding: 1.15rem 1.35rem;
    transition: all 0.25s ease;
}

.milestone-card-item.milestone-progress .milestone-card-content {
    background: linear-gradient(135deg, var(--bg-secondary), rgba(56, 193, 185, 0.05));
    border-color: rgba(56, 193, 185, 0.35);
    border-left-color: var(--primary-color);
    box-shadow: 0 4px 14px rgba(56, 193, 185, 0.08);
}

.milestone-card-item.milestone-done .milestone-card-content,
.milestone-card-item.milestone-approved .milestone-card-content {
    border-color: rgba(16, 185, 129, 0.3);
    border-left-color: #10b981;
}

.milestone-card-item.milestone-revision .milestone-card-content {
    border-color: rgba(239, 68, 68, 0.3);
    border-left-color: #ef4444;
}

.milestone-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 0.65rem;
}

.milestone-title-area {
    min-width: 0;
}

.milestone-step-number {
    display: inline-block;
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    color: var(--primary-color);
    background: rgba(56, 193, 185, 0.12);
    padding: 0.15rem 0.55rem;
    border-radius: 6px;
    letter-spacing: 0.04em;
    margin-bottom: 0.35rem;
}

.milestone-card-heading {
    font-size: 1.02rem;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.35;
    margin: 0;
}

.milestone-pill-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.74rem;
    font-weight: 700;
    padding: 0.28rem 0.75rem;
    border-radius: 999px;
    flex-shrink: 0;
    white-space: nowrap;
}

.badge-start { background: rgba(100, 116, 139, 0.14); color: #64748b; }
.badge-progress { background: rgba(56, 193, 185, 0.15); color: var(--primary-color); }
.badge-done { background: rgba(16, 185, 129, 0.15); color: #10b981; }
.badge-revision, .badge-revisi_request { background: rgba(239, 68, 68, 0.15); color: #ef4444; }
.badge-approved { background: rgba(99, 102, 241, 0.15); color: #6366f1; }

.milestone-card-desc {
    font-size: 0.88rem;
    color: var(--text-secondary);
    line-height: 1.6;
    background: var(--bg-primary);
    border: 1px solid var(--border-light);
    border-radius: 10px;
    padding: 0.75rem 0.95rem;
    margin-bottom: 0.85rem;
}

.milestone-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 0.75rem;
    border-top: 1px dashed var(--border-color);
    flex-wrap: wrap;
    gap: 0.75rem;
}

.milestone-timestamps {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    flex-wrap: wrap;
    font-size: 0.78rem;
    color: var(--text-muted);
}

.timestamp-item {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}

.timestamp-completed {
    color: #10b981;
    font-weight: 600;
}

/* Milestone Action Buttons */
.milestone-actions-group {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.42rem 0.85rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
}

.action-btn.btn-start {
    background: var(--primary-color);
    color: #ffffff;
}

.action-btn.btn-start:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(56, 193, 185, 0.3);
}

.action-btn.btn-done {
    background: #10b981;
    color: #ffffff;
}

.action-btn.btn-done:hover {
    background: #059669;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(16, 185, 129, 0.3);
}

.action-btn.btn-delete {
    background: transparent;
    color: var(--text-muted);
    border: 1px solid var(--border-color);
    padding: 0.42rem 0.55rem;
}

.action-btn.btn-delete:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border-color: #ef4444;
}

.action-btn.btn-approve {
    background: #10b981;
    color: white;
}

.action-btn.btn-request-revision {
    background: #f59e0b;
    color: white;
}

.completed-check-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.78rem;
    font-weight: 700;
    color: #10b981;
    background: rgba(16, 185, 129, 0.12);
    padding: 0.3rem 0.75rem;
    border-radius: 999px;
}

/* Empty Milestones State */
.empty-milestones-box {
    text-align: center;
    padding: 3rem 1.5rem;
}

.empty-icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.85rem;
    margin-bottom: 0.85rem;
}

.empty-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 0.35rem;
}

.empty-text {
    font-size: 0.88rem;
    color: var(--text-secondary);
    max-width: 400px;
    margin: 0 auto;
    line-height: 1.5;
}

/* Legend Bar */
.milestone-legend-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.9rem 1.5rem;
    background: var(--bg-secondary);
    border-top: 1px solid var(--border-color);
    flex-wrap: wrap;
    gap: 0.65rem;
}

.legend-header-title {
    font-size: 0.74rem;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.legend-list {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.legend-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.74rem;
    font-weight: 600;
    color: var(--text-secondary);
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    padding: 0.22rem 0.6rem;
    border-radius: 999px;
}

.legend-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
}

.dot-start { background: #64748b; }
.dot-progress { background: var(--primary-color); }
.dot-done { background: #10b981; }
.dot-revision { background: #ef4444; }
.dot-approved { background: #6366f1; }

/* Toast Notifications */
#milestone-toast-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 9999;
    pointer-events: none;
}

.milestone-toast {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: var(--bg-primary);
    color: var(--text-primary);
    padding: 1rem 1.4rem;
    border-radius: 12px;
    font-size: 0.92rem;
    font-weight: 600;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border-color);
    pointer-events: auto;
    animation: toastIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    transition: all 0.3s ease;
}

.milestone-toast.toast-success {
    border-left: 4px solid #10b981;
}

.milestone-toast.toast-error {
    border-left: 4px solid #ef4444;
}

@keyframes toastIn {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Buttons Global Refinements */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-primary {
    background: var(--primary-color);
    color: #ffffff;
}

.btn-primary:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
}

.btn-success {
    background: #10b981;
    color: #ffffff;
    padding: 0.65rem 1.2rem;
}

.btn-success:hover {
    background: #059669;
    transform: translateY(-1px);
}

.btn-danger {
    background: #ef4444;
    color: #ffffff;
    padding: 0.65rem 1.2rem;
}

.btn-danger:hover {
    background: #dc2626;
    transform: translateY(-1px);
}

.action-btn-row {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

/* Responsive Breakpoints */
@media (max-width: 1150px) {
    .hero-meta-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .project-content-grid,
    .project-content-grid.grid-freelancer {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 900px) {
    .project-hero-card {
        grid-template-columns: 1fr;
    }

    .kpi-metric-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .project-hero-title {
        font-size: 1.3rem;
    }

    .hero-meta-grid,
    .kpi-metric-grid {
        grid-template-columns: 1fr;
    }

    .milestone-card-top,
    .milestone-card-footer {
        flex-direction: column;
        align-items: flex-start;
    }

    .milestone-actions-group {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Helper to pre-fill milestone title from quick chips
function fillMilestoneTitle(titleText) {
    const input = document.getElementById('milestone-title-input');
    if (input) {
        input.value = titleText;
        input.focus();
        input.style.borderColor = 'var(--primary-color)';
        setTimeout(() => {
            input.style.borderColor = '';
        }, 500);
    }
}

// Show Modern Toast Notification
function showMilestoneToast(message, type = 'success') {
    const container = document.getElementById('milestone-toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `milestone-toast toast-${type}`;
    
    const iconName = type === 'success' ? 'material-symbols:check-circle-rounded' : 'material-symbols:error-rounded';
    const iconColor = type === 'success' ? '#10b981' : '#ef4444';
    
    toast.innerHTML = `
        <iconify-icon icon="${iconName}" style="font-size: 1.3rem; color: ${iconColor};"></iconify-icon>
        <span>${message}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(15px)';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// Update Milestone Status via AJAX (e.g. Start -> Progress, Progress -> Done)
async function updateMilestoneStatus(milestoneId, newStatus) {
    const card = document.getElementById(`milestone-card-${milestoneId}`);
    const actionsGroup = document.getElementById(`actions-group-${milestoneId}`);
    
    if (actionsGroup) {
        actionsGroup.style.opacity = '0.5';
        actionsGroup.style.pointerEvents = 'none';
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    try {
        const response = await fetch(`/milestones/${milestoneId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ status: newStatus })
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        await response.json();

        const statusMap = {
            'Progress': 'Sedang Dikerjakan',
            'Done': 'Selesai',
            'Start': 'Belum Dimulai',
            'approved': 'Disetujui',
            'revisi_request': 'Menunggu Revisi'
        };

        showMilestoneToast(`Status milestone berhasil diubah ke: ${statusMap[newStatus] || newStatus}!`, 'success');

        setTimeout(() => {
            window.location.reload();
        }, 700);

    } catch (error) {
        console.error('Error updating milestone:', error);
        showMilestoneToast('Gagal mengubah status milestone. Coba lagi nanti.', 'error');
        if (actionsGroup) {
            actionsGroup.style.opacity = '1';
            actionsGroup.style.pointerEvents = 'auto';
        }
    }
}

// Delete Milestone via AJAX (Freelancer Only)
async function deleteMilestoneItem(milestoneId) {
    if (!confirm('Apakah Anda yakin ingin menghapus tahapan milestone ini?')) {
        return;
    }

    const card = document.getElementById(`milestone-card-${milestoneId}`);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    try {
        const response = await fetch(`/milestones/${milestoneId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        showMilestoneToast('Milestone berhasil dihapus!', 'success');

        if (card) {
            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '0';
            card.style.transform = 'translateX(30px)';
            setTimeout(() => {
                window.location.reload();
            }, 500);
        }

    } catch (error) {
        console.error('Error deleting milestone:', error);
        showMilestoneToast('Gagal menghapus milestone.', 'error');
    }
}
</script>
@endpush
