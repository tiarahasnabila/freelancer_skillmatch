{{--
    Greeting banner untuk halaman dashboard tiap role.
    Pemakaian: @include('partials.dashboard-greeting', ['role' => 'client', 'stats' => [['icon' => '...', 'label' => '...', 'value' => 1]]])
--}}
@php
    $greetUser = auth()->user();
    $hour = (int) now()->format('H');
    $greetTime = match (true) {
        $hour < 11 => 'Selamat pagi',
        $hour < 15 => 'Selamat siang',
        $hour < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };
    $greetRole = $role ?? $greetUser->role;
    $greetStats = $stats ?? [];

    $greetCopy = match ($greetRole) {
        'freelancer' => [
            'subtitle' => 'Siap menerima project baru hari ini? Cek pesanan dari client dan kelola jasa Anda.',
            'cta' => ['url' => url('/freelancer/services/create'), 'icon' => 'material-symbols:add-circle', 'label' => 'Tambah Jasa'],
            'badge' => 'Freelancer',
        ],
        'admin' => [
            'subtitle' => 'Pantau aktivitas platform, pengguna, dan pendapatan SkillMatch dalam satu tempat.',
            'cta' => null,
            'badge' => 'Admin',
        ],
        default => [
            'subtitle' => 'Temukan freelancer terbaik untuk project Anda. Pilih kategori di bawah untuk mulai mencari.',
            'cta' => ['url' => '#talents', 'icon' => 'material-symbols:search', 'label' => 'Cari Freelancer'],
            'badge' => 'Client',
        ],
    };

    $greetFirstName = \Illuminate\Support\Str::of($greetUser->name)->trim()->before(' ')->toString();
    $greetAvatar = optional($greetUser->profile)->avatar_url
        ?: 'https://ui-avatars.com/api/?size=120&background=ffffff&color=2a9d95&bold=true&name=' . urlencode($greetUser->name);
@endphp

<style>
.dash-greeting {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    flex-wrap: wrap;
    padding: 1.5rem 1.75rem;
    margin-bottom: 1.5rem;
    border-radius: 20px;
    color: #fff;
    background: linear-gradient(135deg, #38C1B9 0%, #2a9d95 55%, #4f46e5 140%);
    box-shadow: 0 10px 30px rgba(56, 193, 185, 0.25);
}
.dash-greeting::before,
.dash-greeting::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.12);
    pointer-events: none;
}
.dash-greeting::before { width: 220px; height: 220px; right: -60px; top: -90px; }
.dash-greeting::after { width: 140px; height: 140px; right: 140px; bottom: -80px; }

.dash-greeting-avatar {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid rgba(255, 255, 255, 0.8);
    background: #fff;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
}
.dash-greeting-text { flex: 1; min-width: 220px; position: relative; z-index: 1; }
.dash-greeting-badge {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
    background: rgba(255, 255, 255, 0.22);
    padding: 0.2rem 0.65rem;
    border-radius: 999px;
    margin-bottom: 0.4rem;
}
.dash-greeting-title { font-size: 1.6rem; font-weight: 800; line-height: 1.25; margin: 0 0 0.3rem; color: #fff; }
.dash-greeting-sub { font-size: 0.92rem; opacity: .92; margin: 0; max-width: 560px; color: #fff; }

.dash-greeting-side {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
}
.dash-greeting-stat {
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(6px);
    border-radius: 14px;
    padding: 0.55rem 1rem;
    text-align: center;
    min-width: 92px;
}
.dash-greeting-stat strong { display: block; font-size: 1.25rem; font-weight: 800; line-height: 1.2; }
.dash-greeting-stat span { font-size: 0.7rem; opacity: .9; text-transform: uppercase; letter-spacing: .05em; }

.dash-greeting-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    background: #fff;
    color: #2a9d95;
    font-weight: 800;
    font-size: 0.88rem;
    padding: 0.7rem 1.2rem;
    border-radius: 12px;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    transition: all .2s ease;
}
.dash-greeting-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18); color: #2a9d95; text-decoration: none; }

@media (max-width: 640px) {
    .dash-greeting { padding: 1.25rem; }
    .dash-greeting-title { font-size: 1.3rem; }
    .dash-greeting-side { width: 100%; }
    .dash-greeting-cta { width: 100%; justify-content: center; }
}
</style>

<div class="dash-greeting">
    <img class="dash-greeting-avatar" src="{{ $greetAvatar }}" alt="{{ $greetUser->name }}"
         onerror="this.onerror=null; this.src='https://placehold.co/120x120/ffffff/2a9d95?text=%F0%9F%91%A4'">

    <div class="dash-greeting-text">
        <span class="dash-greeting-badge">{{ $greetCopy['badge'] }}</span>
        <h2 class="dash-greeting-title">{{ $greetTime }}, {{ $greetFirstName }}! 👋</h2>
        <p class="dash-greeting-sub">{{ $greetCopy['subtitle'] }}</p>
    </div>

    @if(count($greetStats) || $greetCopy['cta'])
        <div class="dash-greeting-side">
            @foreach($greetStats as $stat)
                <div class="dash-greeting-stat">
                    <strong>{{ $stat['value'] }}</strong>
                    <span>{{ $stat['label'] }}</span>
                </div>
            @endforeach

            @if($greetCopy['cta'])
                <a href="{{ $greetCopy['cta']['url'] }}" class="dash-greeting-cta">
                    <iconify-icon icon="{{ $greetCopy['cta']['icon'] }}"></iconify-icon>
                    {{ $greetCopy['cta']['label'] }}
                </a>
            @endif
        </div>
    @endif
</div>
