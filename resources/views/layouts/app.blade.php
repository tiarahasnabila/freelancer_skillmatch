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
            {{-- Notification Icon (Penting untuk realtime notification) --}}
            <div class="navbar-notifications mr-4">
                <iconify-icon icon="material-symbols:notifications-outline" class="text-2xl"></iconify-icon>
            </div>

            <a href="{{ route('profile.edit') }}" class="navbar-profile">
                @if(auth()->user()->avatar_url ?? false)
                    <img src="{{ auth()->user()->avatar_url }}" alt="Profile">
                @else
                    <iconify-icon icon="material-symbols:person"></iconify-icon>
                @endif
            </a>

            <form method="POST" action="{{ route('logout') }}" class="navbar-logout-form">
                @csrf
                <button type="submit" class="navbar-logout" onclick="return confirm('Apakah anda yakin ingin keluar?')">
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

    <script>
        // Global configuration for Laravel Echo and User ID
        window.Laravel = {
            userId: @json(auth()->id()), // ID user untuk channel private
            csrfToken: '{{ csrf_token() }}'
        };
    </script>

    {{-- Pastikan Vite memuat app.js yang berisi konfigurasi Echo/Reverb --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
            const searchBtn = document.getElementById('searchBtn');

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