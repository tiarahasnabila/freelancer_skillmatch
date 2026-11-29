{{-- 
    Halaman Profil Publik
    Menampilkan profil user lain beserta daftar layanan jasa yang mereka tawarkan.
    Client dapat memulai chat dari layanan yang tersedia.
--}}
@extends('layouts.app')

@section('page-title', 'Profile')

@section('navigation')
    <a href="{{ route('dashboard') }}" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:dashboard"></iconify-icon>
        </div>
        <span class="nav-text">Dashboard</span>
    </a>
    <a href="#" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:chat"></iconify-icon>
        </div>
        <span class="nav-text">Chat</span>
        <span class="nav-badge" id="chat-badge" style="{{ ($unreadChatCount ?? 0) > 0 ? '' : 'display: none;' }}">{{ $unreadChatCount ?? 0 }}</span>
    </a>
    <a href="#" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:list-alt"></iconify-icon>
        </div>
        <span class="nav-text">Orders</span>
    </a>
@endsection

@push('styles')
<style>
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 1.25rem;
    padding: 0.45rem 0.9rem 0.45rem 0.55rem;
    border-radius: 999px;
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    transition: all 0.2s ease;
}
.back-btn:hover {
    color: var(--primary-color);
    border-color: var(--primary-color);
    transform: translateX(-2px);
}

.profile-container {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 1.75rem;
    align-items: start;
    max-width: 1150px;
    margin: 0 auto;
}

/* ===== Profile card (left) ===== */
.profile-card {
    background: var(--bg-primary);
    border-radius: 20px;
    border: 1px solid var(--border-light);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    position: sticky;
    top: 90px;
}
.profile-cover {
    height: 110px;
    background: linear-gradient(135deg, #38C1B9 0%, #2a9d95 50%, #4f46e5 120%);
    position: relative;
}
.profile-cover::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 20% 120%, rgba(255,255,255,.25), transparent 50%),
        radial-gradient(circle at 90% -20%, rgba(255,255,255,.2), transparent 45%);
}
.profile-body {
    padding: 0 1.5rem 1.75rem;
    text-align: center;
}
.profile-image {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin: -60px auto 1rem;
    display: block;
    border: 5px solid var(--bg-primary);
    box-shadow: var(--shadow-lg);
    position: relative;
    background: var(--bg-muted);
}
.profile-name {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}
.profile-role {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--primary-color);
    background: rgba(56, 193, 185, 0.12);
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    margin-bottom: 1.1rem;
}
.profile-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}
.stat-box {
    background: var(--bg-secondary);
    border: 1px solid var(--border-light);
    border-radius: 12px;
    padding: 0.7rem 0.5rem;
}
.stat-box .stat-value {
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--text-primary);
    display: block;
}
.stat-box .stat-label {
    font-size: 0.7rem;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: .04em;
}
.profile-skills {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
}
.skill-tag {
    background: rgba(56, 193, 185, 0.12);
    color: var(--primary-color);
    border: 1px solid rgba(56, 193, 185, 0.3);
    padding: 0.3rem 0.8rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: capitalize;
}
.profile-contact {
    text-align: left;
    background: var(--bg-secondary);
    border: 1px solid var(--border-light);
    border-radius: 12px;
    padding: 0.85rem 1rem;
    margin-bottom: 1.25rem;
}
.contact-item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    color: var(--text-secondary);
    font-size: 0.85rem;
    word-break: break-all;
}
.contact-item iconify-icon {
    color: var(--primary-color);
    font-size: 1.15rem;
    flex-shrink: 0;
}
.profile-section-title {
    text-align: left;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--text-secondary);
    margin-bottom: 0.5rem;
}
.profile-bio {
    text-align: left;
    color: var(--text-secondary);
    line-height: 1.65;
    font-size: 0.88rem;
}
.achievement-box {
    margin-top: 1rem;
    text-align: left;
    display: flex;
    gap: 0.65rem;
    background: linear-gradient(135deg, rgba(245,158,11,.1), rgba(245,158,11,.04));
    border: 1px solid rgba(245,158,11,.3);
    border-radius: 12px;
    padding: 0.85rem 1rem;
    font-size: 0.82rem;
    line-height: 1.55;
    color: var(--text-secondary);
}
.achievement-box iconify-icon {
    color: #f59e0b;
    font-size: 1.4rem;
    flex-shrink: 0;
}

/* ===== Services (right) ===== */
.services-section {
    background: var(--bg-primary);
    border-radius: 20px;
    padding: 1.75rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
}
.services-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
}
.services-title {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.services-title iconify-icon { color: var(--primary-color); }
.services-count {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--primary-color);
    background: rgba(56,193,185,.12);
    padding: 0.25rem 0.7rem;
    border-radius: 999px;
}

.service-item {
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
    padding: 1.25rem;
    border: 1px solid var(--border-color);
    border-radius: 16px;
    background: var(--bg-primary);
    transition: all 0.25s ease;
    margin-bottom: 1rem;
    position: relative;
    overflow: hidden;
}
.service-item::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    background: var(--primary-color);
    opacity: 0;
    transition: opacity .25s ease;
}
.service-item:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-color);
}
.service-item:hover::before { opacity: 1; }
.service-item:last-child { margin-bottom: 0; }

.service-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
}
.service-info { flex: 1; min-width: 0; }
.service-category {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--primary-color);
    text-transform: capitalize;
    margin-bottom: 0.35rem;
}
.service-name {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.6rem;
}
.service-status-wrapper {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
.service-status {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.25rem 0.7rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
}
.service-status::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
}
.service-status.available { background: rgba(34,197,94,.12); color: #16a34a; }
.service-status.not-available { background: rgba(239,68,68,.12); color: #dc2626; }

.service-price {
    font-size: 1.05rem;
    color: var(--primary-color);
    font-weight: 800;
}
.service-price small {
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--text-secondary);
    margin-right: 0.25rem;
}
.service-description {
    color: var(--text-secondary);
    font-size: 0.9rem;
    line-height: 1.6;
}
.service-project {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--text-secondary);
    font-size: 0.8rem;
    word-break: break-all;
    background: var(--bg-secondary);
    border: 1px dashed var(--border-color);
    border-radius: 8px;
    padding: 0.4rem 0.7rem;
    width: fit-content;
    max-width: 100%;
}
.service-project iconify-icon { color: var(--primary-color); flex-shrink: 0; }

.service-chat-btn {
    background: linear-gradient(135deg, #38C1B9, #2a9d95);
    color: white;
    border: none;
    padding: 0.6rem 1.4rem;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    font-size: 0.85rem;
    transition: all 0.2s ease;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 12px rgba(56,193,185,.3);
}
.service-chat-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(56,193,185,.4);
}
.service-chat-btn:disabled {
    background: var(--bg-muted);
    color: var(--text-secondary);
    box-shadow: none;
    cursor: not-allowed;
    transform: none;
}
.empty-services {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--text-secondary);
}
.empty-services iconify-icon { font-size: 3rem; opacity: .5; }

@media (max-width: 1024px) {
    .profile-container { grid-template-columns: 1fr; }
    .profile-card { position: static; }
}
@media (max-width: 640px) {
    .services-section { padding: 1.1rem; }
    .service-header { flex-direction: column; }
    .service-chat-btn { width: 100%; justify-content: center; }
    .service-chat-btn-form { width: 100%; }
}
</style>
@endpush

@section('content')
    @php
        $dashboardRoute = match(auth()->user()->role) {
            'client' => route('client.dashboard'),
            'freelancer' => route('freelancer.dashboard'),
            'admin' => route('admin.dashboard'),
            default => route('dashboard'),
        };

        $rawSkills = $user->profile->skills ?? null;
        $skills = is_array($rawSkills)
            ? $rawSkills
            : array_filter(array_map('trim', explode(',', (string) $rawSkills)));
        if (empty($skills)) {
            $skills = ['UI Design', 'Front-End'];
        }
        $avatar = $user->profile->avatar_url ?? 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?w=200&h=200&fit=crop&crop=face';
        $bio = $user->profile->bio ?? null;
        $achievement = $user->profile->achievement ?? null;
        $activeJobs = $user->jobs->where('is_active', true)->count();
    @endphp

    <a href="{{ $dashboardRoute }}" class="back-btn">
        <iconify-icon icon="material-symbols:chevron-left" style="font-size:1.2rem"></iconify-icon>
        Back
    </a>

    <div class="profile-container">
        <!-- Left - Profile Info -->
        <aside class="profile-left">
            <div class="profile-card">
                <div class="profile-cover"></div>
                <div class="profile-body">
                    <img src="{{ $avatar }}" alt="Profile" class="profile-image">
                    <h1 class="profile-name">{{ $user->name }}</h1>
                    <div class="profile-role">
                        <iconify-icon icon="material-symbols:verified"></iconify-icon>
                        Freelancer
                    </div>

                    <div class="profile-stats">
                        <div class="stat-box">
                            <span class="stat-value">{{ $user->jobs->count() }}</span>
                            <span class="stat-label">Services</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-value">{{ $activeJobs }}</span>
                            <span class="stat-label">Available</span>
                        </div>
                    </div>

                    <div class="profile-skills">
                        @foreach($skills as $skill)
                            <span class="skill-tag">{{ $skill }}</span>
                        @endforeach
                    </div>

                    <div class="profile-contact">
                        <div class="contact-item">
                            <iconify-icon icon="material-symbols:mail"></iconify-icon>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>

                    <div class="profile-section-title">About</div>
                    <div class="profile-bio">
                        <p>{{ $bio ?: "Freelancer profesional yang siap membantu kebutuhan project Anda dengan hasil berkualitas dan tepat waktu." }}</p>
                    </div>

                    @if($achievement)
                        <div class="achievement-box">
                            <iconify-icon icon="material-symbols:emoji-events"></iconify-icon>
                            <span>{{ $achievement }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </aside>

        <!-- Right - Services -->
        <section class="profile-right">
            <div class="services-section">
                <div class="services-heading">
                    <h2 class="services-title">
                        <iconify-icon icon="material-symbols:work"></iconify-icon>
                        Jasa
                    </h2>
                    <span class="services-count">{{ $user->jobs->count() }} layanan</span>
                </div>

                @forelse($user->jobs as $job)
                    <div class="service-item">
                        <div class="service-header">
                            <div class="service-info">
                                @if($job->category)
                                    <div class="service-category">
                                        <iconify-icon icon="material-symbols:sell"></iconify-icon>
                                        {{ $job->category->name }}
                                    </div>
                                @endif
                                <h3 class="service-name">{{ $job->title }}</h3>
                                <div class="service-status-wrapper">
                                    <span class="service-status {{ $job->is_active ? 'available' : 'not-available' }}">
                                        {{ $job->is_active ? 'Available' : 'Not Available' }}
                                    </span>
                                    <span class="service-price"><small>Mulai dari</small>Rp{{ number_format($job->starting_price, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- Memulai percakapan baru terkait jasa ini --}}
                            @if($job->is_active)
                                <form action="{{ route('chat.store') }}" method="POST" class="service-chat-btn-form">
                                    @csrf
                                    <input type="hidden" name="client_id" value="{{ auth()->id() }}">
                                    <input type="hidden" name="freelancer_id" value="{{ $user->id }}">
                                    <input type="hidden" name="job_id" value="{{ $job->id }}">
                                    <button type="submit" class="service-chat-btn">
                                        <iconify-icon icon="material-symbols:chat"></iconify-icon>
                                        Chat
                                    </button>
                                </form>
                            @else
                                <button class="service-chat-btn" disabled>
                                    <iconify-icon icon="material-symbols:chat-disabled"></iconify-icon>
                                    Chat
                                </button>
                            @endif
                        </div>

                        <p class="service-description">{{ $job->description }}</p>
                        <span class="service-project">
                            <iconify-icon icon="material-symbols:link"></iconify-icon>
                            contoh project : https://link-project-{{ Str::slug($job->title) }}
                        </span>
                    </div>
                @empty
                    <div class="empty-services">
                        <iconify-icon icon="material-symbols:work-off"></iconify-icon>
                        <p>Freelancer ini belum memiliki layanan.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
