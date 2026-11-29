{{-- 
    Layout Aplikasi Utama
    Mewarisi dari layouts.core dan mengatur struktur navbar, sidebar, dan konten utama.
--}}
@extends('layouts.core')

{{-- Tambahkan CSRF Token agar Laravel Echo bisa melakukan Auth --}}
@section('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('body')
    <div class="top-navbar">
        <div class="navbar-left">
            <div class="sidebar-toggle" id="sidebarToggle" style="display: none;">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <a href="@yield('dashboard-route', route('dashboard'))" class="navbar-brand">
                Skill<span>Match</span>
            </a>
            <h1 class="navbar-title">@yield('page-title', 'Dashboard')</h1>
        </div>

        @hasSection('navbar-center')
            <div class="navbar-center">
                @yield('navbar-center')
            </div>
        @else
            <div class="navbar-center">
                @component('components.search')
                    @slot('placeholder', 'Search...')
                    @slot('action', '#')
                @endcomponent
            </div>
        @endif

        <div class="navbar-right">
            {{-- Theme Toggle (Light / Dark Mode) --}}
            <button type="button" class="theme-toggle-btn" id="theme-toggle-btn" aria-label="Ganti Tema" title="Ganti Mode Gelap / Terang">
                <iconify-icon icon="material-symbols:dark-mode-outline" id="theme-icon-dark"></iconify-icon>
                <iconify-icon icon="material-symbols:light-mode-outline" id="theme-icon-light" style="display: none;"></iconify-icon>
            </button>

            {{-- Notification Icon & Dropdown --}}
            <div class="navbar-notifications" id="notif-wrapper">
                <button type="button" class="notif-btn" id="notif-btn" aria-label="Notifikasi">
                    <iconify-icon icon="material-symbols:notifications-outline"></iconify-icon>
                    <span class="notif-badge" id="notif-badge" style="{{ ($unreadNotificationCount ?? 0) > 0 ? '' : 'display: none;' }}">
                        {{ ($unreadNotificationCount ?? 0) > 99 ? '99+' : ($unreadNotificationCount ?? 0) }}
                    </span>
                </button>

                {{-- Notification Dropdown --}}
                <div class="notif-dropdown" id="notif-dropdown">
                    <div class="notif-header">
                        <div class="notif-header-title">
                            <span>Notifikasi</span>
                            <span class="notif-count-pill" id="notif-count-pill" style="{{ ($unreadNotificationCount ?? 0) > 0 ? '' : 'display: none;' }}">
                                {{ ($unreadNotificationCount ?? 0) }} baru
                            </span>
                        </div>
                        <button type="button" class="notif-mark-read-btn" id="mark-all-read-btn" title="Tandai semua dibaca">
                            <iconify-icon icon="material-symbols:done-all"></iconify-icon>
                            <span>Tandai dibaca</span>
                        </button>
                    </div>

                    <div class="notif-body" id="notif-list">
                        @forelse($recentNotifications ?? [] as $notif)
                            <a href="{{ route('notifications.read', $notif->id) }}" class="notif-item {{ !$notif->is_read ? 'unread' : '' }}" data-id="{{ $notif->id }}">
                                <div class="notif-item-icon {{ $notif->type === 'message' ? 'icon-message' : ($notif->type === 'offer' ? 'icon-offer' : 'icon-default') }}">
                                    @if($notif->type === 'message')
                                        <iconify-icon icon="material-symbols:chat-bubble-outline"></iconify-icon>
                                    @elseif($notif->type === 'offer')
                                        <iconify-icon icon="material-symbols:local-offer-outline"></iconify-icon>
                                    @else
                                        <iconify-icon icon="material-symbols:notifications-outline"></iconify-icon>
                                    @endif
                                </div>
                                <div class="notif-item-content">
                                    <div class="notif-item-header">
                                        <span class="notif-type-tag {{ $notif->type === 'message' ? 'tag-message' : ($notif->type === 'offer' ? 'tag-offer' : '') }}">
                                            {{ $notif->type === 'message' ? 'Pesan Baru' : ($notif->type === 'offer' ? 'Penawaran' : 'Info') }}
                                        </span>
                                        <span class="notif-time">{{ $notif->created_at ? $notif->created_at->diffForHumans() : 'Baru saja' }}</span>
                                    </div>
                                    <p class="notif-text">{{ $notif->content }}</p>
                                </div>
                                @if(!$notif->is_read)
                                    <span class="notif-unread-dot" title="Belum dibaca"></span>
                                @endif
                            </a>
                        @empty
                            <div class="notif-empty" id="notif-empty">
                                <iconify-icon icon="material-symbols:notifications-off-outline" class="notif-empty-icon"></iconify-icon>
                                <p>Tidak ada notifikasi baru</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="navbar-profile">
                @if(auth()->user()->avatar_url ?? false)
                    <img src="{{ auth()->user()->avatar_url }}" alt="Profile">
                @else
                    <iconify-icon icon="material-symbols:person"></iconify-icon>
                @endif
            </a>

            <form method="POST" action="{{ route('logout') }}" id="global-logout-form" class="navbar-logout-form">
                @csrf
                <button type="button" class="navbar-logout" onclick="openLogoutModal()">
                    <iconify-icon icon="material-symbols:logout"></iconify-icon>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Sidebar Navigation --}}
    <div class="sidebar" id="sidebar">
        <nav>
            @yield('navigation') {{-- Slot navigasi dinamis berdasarkan role user --}}
        </nav>
    </div>

    <main class="main-content">
        @yield('content')
    </main>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar Toggle
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            if(toggle && sidebar) {
                toggle.addEventListener('click', () => sidebar.classList.toggle('active'));
            }

            // Search functionality (Debounce)
            const searchInput = document.getElementById('globalSearch');
            if (searchInput) {
                let searchTimeout;
                const performSearch = (query) => {
                    if (typeof window.performSearch === 'function') {
                        window.performSearch(query);
                    }
                };

                searchInput.addEventListener('input', function(e) {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => performSearch(e.target.value.trim()), 300);
                });
            }
        });
    </script>
    @endpush
@endsection