{{-- 
    Dashboard Admin
    Menampilkan statistik platform (Freelancer, Client, Order, Profit) dan manajemen user.
--}}
@extends('layouts.app')

@section('page-title', 'Admin Dashboard')

@section('navigation')
    <a href="/admin-dashboard" class="nav-item active">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:dashboard"></iconify-icon>
        </div>
        <span class="nav-text">Dashboard</span>
    </a>
    <a href="/admin/orders" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:list-alt"></iconify-icon>
        </div>
        <span class="nav-text">Orders</span>
    </a>
@endsection

@push('styles')
<style>
/* Admin-specific styles */
.admin-layout .navbar-brand { color: var(--primary-color); }
.admin-layout .nav-item.active { background: var(--secondary-color); color: white; }

.nav-item { transition: all 0.2s ease; cursor: pointer; }
.nav-item:hover { background: var(--primary-color); color: white; text-decoration: none; }
.nav-item:hover .nav-text { color: white; }

/* ===== Stats ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.25rem;
    margin-bottom: 1.75rem;
}
.stat-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 1rem;
    background: var(--bg-primary);
    border-radius: 16px;
    padding: 1.25rem 1.35rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
    transition: all 0.25s ease;
    overflow: hidden;
}
.stat-card::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    background: var(--accent, var(--primary-color));
}
.stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    color: white;
    flex-shrink: 0;
    background: var(--accent-bg);
    box-shadow: 0 6px 14px var(--accent-shadow);
}
.stat-card.freelance { --accent: #6366f1; --accent-bg: linear-gradient(135deg, #6366f1, #8b5cf6); --accent-shadow: rgba(99,102,241,.3); }
.stat-card.client    { --accent: #f59e0b; --accent-bg: linear-gradient(135deg, #f59e0b, #f97316); --accent-shadow: rgba(245,158,11,.3); }
.stat-card.order     { --accent: #10b981; --accent-bg: linear-gradient(135deg, #10b981, #059669); --accent-shadow: rgba(16,185,129,.3); }

.stat-info { min-width: 0; }
.stat-title {
    font-size: 0.78rem;
    color: var(--text-secondary);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    margin-bottom: 0.15rem;
}
.stat-number {
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.15;
}
.stat-label { font-size: 0.75rem; color: var(--text-muted); }

.stat-card.profit {
    background: linear-gradient(135deg, #38C1B9, #2a9d95 60%, #4f46e5 150%);
    border: none;
    color: #fff;
    box-shadow: 0 10px 26px rgba(56, 193, 185, 0.3);
}
.stat-card.profit::before { display: none; }
.stat-card.profit .stat-icon { background: rgba(255,255,255,.22); box-shadow: none; }
.stat-card.profit .stat-title,
.stat-card.profit .stat-label { color: rgba(255,255,255,.85); }
.stat-card.profit .stat-number { color: #fff; font-size: 1.5rem; }

/* ===== Users ===== */
.users-section {
    background: var(--bg-primary);
    border-radius: 18px;
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
}
.users-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1.1rem;
}
.users-title-wrap { display: flex; align-items: center; gap: 0.6rem; }
.users-title { font-size: 1.25rem; font-weight: 800; color: var(--text-primary); margin: 0; }
.users-count {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--primary-color);
    background: rgba(56,193,185,.12);
    padding: 0.2rem 0.65rem;
    border-radius: 999px;
}

.users-toolbar { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }
.users-search-wrap { position: relative; display: flex; align-items: center; }
.users-search-input {
    padding: 0.65rem 1rem 0.65rem 2.4rem;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    font-size: 0.88rem;
    width: 260px;
    background: var(--bg-secondary);
    color: var(--text-primary);
    transition: all 0.2s ease;
}
.users-search-input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(56, 193, 185, 0.15);
    background: var(--bg-primary);
}
.users-search-icon {
    position: absolute;
    left: 0.75rem; top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    font-size: 1.1rem;
    pointer-events: none;
}
.users-search-btn {
    background: var(--bg-secondary);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
    padding: 0.65rem 1.1rem;
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
}
.users-search-btn:hover { border-color: var(--primary-color); color: var(--primary-color); }
.export-btn {
    background: linear-gradient(135deg, #38C1B9, #2a9d95);
    color: white;
    border: none;
    padding: 0.65rem 1.1rem;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    box-shadow: 0 4px 12px rgba(56, 193, 185, 0.3);
}
.export-btn:hover { color: white; text-decoration: none; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(56, 193, 185, 0.4); }

/* Role filter tabs */
.role-tabs { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
.role-tab {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.4rem 0.9rem;
    border-radius: 999px;
    border: 1px solid var(--border-color);
    background: var(--bg-primary);
    color: var(--text-secondary);
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
}
.role-tab:hover { border-color: var(--primary-color); color: var(--primary-color); }
.role-tab.active { background: var(--primary-color); border-color: var(--primary-color); color: #fff; }
.role-tab .tab-count {
    font-size: 0.7rem;
    background: rgba(0,0,0,.08);
    padding: 0.05rem 0.45rem;
    border-radius: 999px;
}
.role-tab.active .tab-count { background: rgba(255,255,255,.25); }

/* Users Table */
.users-table-container {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid var(--border-light);
    max-height: 560px;
    overflow-y: auto;
}
.users-table { width: 100%; border-collapse: collapse; background: var(--bg-primary); font-size: 0.9rem; }
.users-table th,
.users-table td { padding: 0.85rem 1rem; text-align: left; border-bottom: 1px solid var(--border-light); vertical-align: middle; }
.users-table tbody tr:last-child td { border-bottom: none; }
.users-table th {
    background: var(--bg-secondary);
    font-weight: 700;
    color: var(--text-secondary);
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    position: sticky;
    top: 0;
    z-index: 2;
    white-space: nowrap;
}
.users-table th.sortable { cursor: pointer; user-select: none; }
.users-table th.sortable:hover { background: var(--bg-muted); color: var(--text-primary); }
.sort-arrows { display: inline-block; margin-left: 4px; font-size: 0.9rem; color: var(--text-muted); opacity: 0.7; }
.users-table tbody tr { transition: background 0.15s ease; }
.users-table tbody tr:hover { background: var(--bg-secondary); }
.users-table td { color: var(--text-primary); }
.users-table td.col-email, .users-table td.col-date { color: var(--text-secondary); }

.user-cell { display: flex; align-items: center; gap: 0.7rem; }
.user-avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.8rem;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
    background: linear-gradient(135deg, #38C1B9, #2a9d95);
}
.user-avatar.freelancer { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.user-avatar.client { background: linear-gradient(135deg, #f59e0b, #f97316); }
.user-avatar.admin { background: linear-gradient(135deg, #a855f7, #7c3aed); }
.user-name { font-weight: 600; }

/* Role & Status badges (dark-mode safe) */
.user-role, .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: capitalize;
}
.user-role.freelancer { background: rgba(99,102,241,.14); color: #6366f1; }
.user-role.client { background: rgba(245,158,11,.16); color: #d97706; }
.user-role.admin { background: rgba(168,85,247,.16); color: #9333ea; }

.status-badge { text-transform: none; }
.status-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
.status-badge.active { background: rgba(34,197,94,.14); color: #16a34a; }
.status-badge.inactive { background: rgba(239,68,68,.14); color: #dc2626; }

.empty-row td, .no-match-row td { text-align: center; padding: 2.5rem 1rem; color: var(--text-secondary); }
.no-match-row { display: none; }

/* Responsive */
@media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 768px) {
    .stats-grid { grid-template-columns: 1fr; }
    .users-header { flex-direction: column; align-items: stretch; }
    .users-toolbar { flex-direction: column; align-items: stretch; width: 100%; }
    .users-search-wrap { width: 100%; }
    .users-search-input { width: 100%; }
    .export-btn, .users-search-btn { justify-content: center; }
}
</style>
@endpush

@section('content')
@include('partials.dashboard-greeting', ['role' => 'admin'])

@php
    $countAll = $users->count();
    $countBy = fn ($role) => $users->filter(fn ($u) => strtolower($u->role) === $role)->count();
@endphp

<!-- Stats Section -->
<div class="stats-grid">
    <div class="stat-card freelance">
        <div class="stat-icon"><iconify-icon icon="material-symbols:person-check"></iconify-icon></div>
        <div class="stat-info">
            <div class="stat-title">Freelance</div>
            <div class="stat-number">{{ $totalFreelancers ?? 0 }}</div>
            <div class="stat-label">Person</div>
        </div>
    </div>

    <div class="stat-card client">
        <div class="stat-icon"><iconify-icon icon="material-symbols:groups"></iconify-icon></div>
        <div class="stat-info">
            <div class="stat-title">Client</div>
            <div class="stat-number">{{ $totalClients ?? 0 }}</div>
            <div class="stat-label">Person</div>
        </div>
    </div>

    <div class="stat-card order">
        <div class="stat-icon"><iconify-icon icon="material-symbols:shopping-bag"></iconify-icon></div>
        <div class="stat-info">
            <div class="stat-title">Order</div>
            <div class="stat-number">{{ $totalOrders ?? 0 }}</div>
            <div class="stat-label">Orders</div>
        </div>
    </div>

    <div class="stat-card profit">
        <div class="stat-icon"><iconify-icon icon="material-symbols:payments"></iconify-icon></div>
        <div class="stat-info">
            <div class="stat-title">Profit</div>
            <div class="stat-number">Rp{{ number_format($totalProfit ?? 0, 0, ',', '.') }}</div>
            <div class="stat-label">Total pendapatan</div>
        </div>
    </div>
</div>

<!-- Users Section -->
<div class="users-section">
    <div class="users-header">
        <div class="users-title-wrap">
            <h2 class="users-title">Users</h2>
            <span class="users-count" id="usersCount">{{ $countAll }} users</span>
        </div>
        <div class="users-toolbar">
            <div class="users-search-wrap">
                <iconify-icon icon="material-symbols:search" class="users-search-icon"></iconify-icon>
                <input type="text" class="users-search-input" placeholder="Search users..." id="userSearch">
            </div>
            <button class="users-search-btn" onclick="performSearch()">Search</button>
            <a href="{{ route('admin.exportUsersProfitPdf') }}" class="export-btn">
                <iconify-icon icon="material-symbols:download"></iconify-icon>
                EXPORT DATA
            </a>
        </div>
    </div>

    <div class="role-tabs" id="roleTabs">
        <button type="button" class="role-tab active" data-role="all">Semua <span class="tab-count">{{ $countAll }}</span></button>
        <button type="button" class="role-tab" data-role="admin">Admin <span class="tab-count">{{ $countBy('admin') }}</span></button>
        <button type="button" class="role-tab" data-role="client">Client <span class="tab-count">{{ $countBy('client') }}</span></button>
        <button type="button" class="role-tab" data-role="freelancer">Freelancer <span class="tab-count">{{ $countBy('freelancer') }}</span></button>
    </div>

    <div class="users-table-container">
        <table class="users-table">
            <thead>
                <tr>
                    <th class="sortable" onclick="sortTable(0, this)">
                        User Role
                        <span class="sort-arrows">↕</span>
                    </th>
                    <th>Name</th>
                    <th>Email</th>
                    <th class="sortable" onclick="sortTable(3, this)">
                        Applied Date
                        <span class="sort-arrows">↕</span>
                    </th>
                    <th class="sortable" onclick="sortTable(4, this)">
                        Status
                        <span class="sort-arrows">↕</span>
                    </th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                @forelse($users as $user)
                    @php
                        $roleKey = strtolower($user->role);
                        $isActive = $user->is_active ?? true; // Asumsi is_active default true jika null
                        $initials = collect(preg_split('/\s+/', trim($user->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    @endphp
                    <tr data-role="{{ $roleKey }}"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}">
                        <td>
                            <span class="user-role {{ $roleKey }}">{{ ucfirst($user->role) }}</span>
                        </td>
                        <td>
                            <div class="user-cell">
                                <span class="user-avatar {{ $roleKey }}">{{ $initials }}</span>
                                <span class="user-name">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="col-email">{{ $user->email }}</td>
                        <td class="col-date">{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <span class="status-badge {{ $isActive ? 'active' : 'inactive' }}">
                                {{ $isActive ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5">No users found.</td>
                    </tr>
                @endforelse
                <tr class="no-match-row" id="noMatchRow">
                    <td colspan="5">Tidak ada user yang cocok dengan pencarian.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
let activeRole = 'all';

// Fungsi pencarian user di tabel (digabung dengan filter role)
window.performSearch = function(query = null) {
    if (query === null) {
        query = document.getElementById('userSearch').value;
    }
    query = (query || '').toLowerCase().trim();

    const rows = document.querySelectorAll('#usersTableBody tr[data-role]');
    let visibleCount = 0;

    rows.forEach(function(row) {
        const role = (row.getAttribute('data-role') || '').toLowerCase();
        const name = (row.getAttribute('data-name') || '').toLowerCase();
        const email = (row.getAttribute('data-email') || '').toLowerCase();

        const matchRole = activeRole === 'all' || role === activeRole;
        const matchQuery = query === '' || role.includes(query) || name.includes(query) || email.includes(query);

        if (matchRole && matchQuery) {
            row.style.display = 'table-row';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const noMatch = document.getElementById('noMatchRow');
    if (noMatch) noMatch.style.display = (visibleCount === 0 && rows.length > 0) ? 'table-row' : 'none';

    const counter = document.getElementById('usersCount');
    if (counter) counter.textContent = visibleCount + ' users';
};

// Sorting functionality
let sortOrder = {};

window.sortTable = function(columnIndex, headerElement) {
    const table = document.querySelector('.users-table tbody');
    const rows = Array.from(table.querySelectorAll('tr[data-role]'));
    const isAscending = !sortOrder[columnIndex];

    sortOrder[columnIndex] = isAscending;

    // Reset all arrows
    document.querySelectorAll('.sort-arrows').forEach(arrow => {
        arrow.textContent = '↕';
        arrow.style.color = 'var(--text-muted)';
    });

    // Update current arrow
    const arrow = headerElement.querySelector('.sort-arrows');
    arrow.textContent = isAscending ? '↑' : '↓';
    arrow.style.color = 'var(--primary-color)';

    // Sort rows
    rows.sort((a, b) => {
        let aValue = a.cells[columnIndex].textContent.trim();
        let bValue = b.cells[columnIndex].textContent.trim();

        if (columnIndex === 3) { // Applied Date column
            const dateA = parseDate(aValue);
            const dateB = parseDate(bValue);
            return isAscending ? dateB - dateA : dateA - dateB;
        } else if (columnIndex === 0) { // User Role column
            const roleOrder = { 'admin': 3, 'client': 2, 'freelancer': 1 };
            const roleA = aValue.toLowerCase();
            const roleB = bValue.toLowerCase();
            return isAscending ?
                (roleOrder[roleB] || 0) - (roleOrder[roleA] || 0) :
                (roleOrder[roleA] || 0) - (roleOrder[roleB] || 0);
        } else if (columnIndex === 4) { // Status column
            const statusOrder = { 'active': 2, 'inactive': 1 };
            const statusA = aValue.toLowerCase();
            const statusB = bValue.toLowerCase();
            return isAscending ?
                (statusOrder[statusB] || 0) - (statusOrder[statusA] || 0) :
                (statusOrder[statusA] || 0) - (statusOrder[statusB] || 0);
        } else {
            aValue = aValue.toLowerCase();
            bValue = bValue.toLowerCase();
            if (isAscending) {
                return aValue < bValue ? -1 : aValue > bValue ? 1 : 0;
            } else {
                return aValue > bValue ? -1 : aValue < bValue ? 1 : 0;
            }
        }
    });

    const noMatch = document.getElementById('noMatchRow');
    rows.forEach(row => table.insertBefore(row, noMatch));
};

// Helper function to parse dates
function parseDate(dateString) {
    const months = {
        'jan': 0, 'feb': 1, 'mar': 2, 'apr': 3, 'may': 4, 'jun': 5,
        'jul': 6, 'aug': 7, 'sep': 8, 'sept': 8, 'oct': 9, 'nov': 10, 'dec': 11
    };

    const parts = dateString.toLowerCase().split(/[\s,]+/);
    if (parts.length >= 3) {
        const month = months[parts[0]] !== undefined ? months[parts[0]] : 0;
        const day = parseInt(parts[1]) || 1;
        const year = parseInt(parts[2]) || new Date().getFullYear();
        return new Date(year, month, day);
    }

    return new Date(dateString);
}

document.addEventListener('DOMContentLoaded', function() {
    // Live search
    const searchInput = document.getElementById('userSearch');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value;
            searchTimeout = setTimeout(() => performSearch(query), 250);
        });
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); performSearch(); }
        });
    }

    // Role filter tabs
    document.querySelectorAll('#roleTabs .role-tab').forEach(function(tab) {
        tab.addEventListener('click', function() {
            document.querySelectorAll('#roleTabs .role-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            activeRole = this.dataset.role;
            performSearch();
        });
    });
});
</script>
@endpush
