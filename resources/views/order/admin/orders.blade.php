{{-- 
    Halaman Manajemen Order (Admin)
    Menampilkan daftar semua order dalam sistem dengan pencarian, filter status, urutan, rentang tanggal, ekspor CSV, dan pagination.
--}}
@extends('layouts.app')

@section('title', 'Orders - SkillMatch Admin')
@section('page-title', 'Orders')

@section('navigation')
    <a href="/admin-dashboard" class="nav-item">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:dashboard"></iconify-icon>
        </div>
        <span class="nav-text">Dashboard</span>
    </a>
    <a href="/admin/orders" class="nav-item active">
        <div class="nav-icon">
            <iconify-icon icon="material-symbols:list-alt"></iconify-icon>
        </div>
        <span class="nav-text">Orders</span>
    </a>
@endsection

@push('styles')
<style>
.orders-section {
    background: var(--bg-primary);
    border-radius: 18px;
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
}
.orders-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
}
.orders-title-wrap { display: flex; align-items: center; gap: 0.6rem; }
.orders-title { font-size: 1.35rem; font-weight: 800; color: var(--text-primary); margin: 0; }
.orders-count {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--primary-color);
    background: rgba(56,193,185,.12);
    padding: 0.2rem 0.65rem;
    border-radius: 999px;
}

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
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    box-shadow: 0 4px 12px rgba(56, 193, 185, 0.3);
}
.export-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(56, 193, 185, 0.4); }

/* Toolbar */
.filter-controls {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    padding: 0.85rem;
    margin-bottom: 1rem;
    background: var(--bg-secondary);
    border: 1px solid var(--border-light);
    border-radius: 14px;
}
.search-box { position: relative; flex: 1; min-width: 220px; }
.search-box iconify-icon {
    position: absolute; left: 0.8rem; top: 50%; transform: translateY(-50%);
    color: var(--text-muted); font-size: 1.1rem; pointer-events: none;
}
.search-box input,
.ctrl-select {
    width: 100%;
    padding: 0.65rem 0.9rem;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    font-size: 0.87rem;
    background: var(--bg-primary);
    color: var(--text-primary);
    transition: all .2s ease;
}
.search-box input { padding-left: 2.4rem; }
.ctrl-select { width: auto; cursor: pointer; }
.search-box input:focus,
.ctrl-select:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(56,193,185,.15);
}
.ctrl-group { display: flex; align-items: center; gap: 0.4rem; }
.ctrl-group iconify-icon { color: var(--text-muted); font-size: 1.15rem; }

/* Status tabs */
.status-tabs { display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem; }
.status-tab {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.4rem 0.9rem;
    border-radius: 999px;
    border: 1px solid var(--border-color);
    background: var(--bg-primary);
    color: var(--text-secondary);
    font-size: 0.8rem; font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
    text-transform: capitalize;
}
.status-tab:hover { border-color: var(--primary-color); color: var(--primary-color); }
.status-tab.active { background: var(--primary-color); border-color: var(--primary-color); color: #fff; }
.status-tab .tab-count { font-size: 0.7rem; background: rgba(0,0,0,.08); padding: 0.05rem 0.45rem; border-radius: 999px; }
.status-tab.active .tab-count { background: rgba(255,255,255,.25); }

/* Table */
.orders-table-container {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid var(--border-light);
}
.orders-table { width: 100%; border-collapse: collapse; background: var(--bg-primary); font-size: 0.9rem; }
.orders-table th,
.orders-table td {
    padding: 0.85rem 1rem;
    text-align: left;
    border-bottom: 1px solid var(--border-light);
    vertical-align: middle;
}
.orders-table tbody tr:last-child td { border-bottom: none; }
.orders-table th {
    background: var(--bg-secondary);
    font-weight: 700;
    color: var(--text-secondary);
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    white-space: nowrap;
}
.orders-table td { color: var(--text-primary); }
.orders-table tbody tr { transition: background .15s ease; }
.orders-table tbody tr:hover { background: var(--bg-secondary); }

.person-cell { display: flex; align-items: center; gap: 0.65rem; min-width: 150px; }
.person-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; font-weight: 800; color: #fff; flex-shrink: 0;
}
.person-avatar.freelancer { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
.person-avatar.client { background: linear-gradient(135deg, #f59e0b, #f97316); }
.person-name { font-weight: 600; }
.order-title { font-weight: 600; max-width: 240px; }
.deadline-cell { color: var(--text-secondary); white-space: nowrap; }
.deadline-cell iconify-icon { color: var(--primary-color); vertical-align: -3px; margin-right: 0.25rem; }
.muted { color: var(--text-muted); }

/* Status Badges (dark-mode safe) */
.status-badge {
    display: inline-flex; align-items: center; gap: 0.35rem;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    font-size: 0.72rem; font-weight: 700;
    text-transform: capitalize;
    white-space: nowrap;
}
.status-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
.status-badge.completed, .status-badge.paid { background: rgba(34,197,94,.14); color: #16a34a; }
.status-badge.on-progress, .status-badge.dp { background: rgba(245,158,11,.16); color: #d97706; }
.status-badge.revision { background: rgba(59,130,246,.14); color: #2563eb; }
.status-badge.pending { background: rgba(148,163,184,.2); color: #64748b; }
.status-badge.failed, .status-badge.unpaid, .status-badge.cancelled { background: rgba(239,68,68,.14); color: #dc2626; }

.report-btn {
    padding: 0.3rem 0.8rem;
    border: 1px solid #ef4444;
    color: #ef4444;
    border-radius: 8px;
    font-size: 0.75rem; font-weight: 600;
    background: transparent;
    cursor: pointer;
    transition: all .2s ease;
}
.report-btn:hover { background: rgba(239,68,68,.1); }

.empty-state { display: none; text-align: center; padding: 3rem 1rem; color: var(--text-secondary); }
.empty-state iconify-icon { font-size: 3rem; opacity: .5; }

/* Pagination */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
    padding-top: 1.1rem;
}
.pagination-info { font-size: 0.87rem; color: var(--text-secondary); }
.pagination-info strong { color: var(--text-primary); }
.pagination-controls { display: flex; align-items: center; gap: 0.4rem; flex-wrap: wrap; }
.pagination-btn {
    min-width: 36px;
    padding: 0.45rem 0.7rem;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--bg-primary);
    color: var(--text-secondary);
    font-size: 0.8rem; font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
}
.pagination-btn:hover:not(:disabled) { border-color: var(--primary-color); color: var(--primary-color); }
.pagination-btn.active { background: var(--primary-color); color: #fff; border-color: var(--primary-color); }
.pagination-btn:disabled { opacity: .45; cursor: not-allowed; }
.page-gap { color: var(--text-muted); padding: 0 0.2rem; }
.go-to-page { display: flex; align-items: center; gap: 0.4rem; margin-left: 0.75rem; font-size: 0.82rem; color: var(--text-secondary); }
.go-to-page input {
    width: 60px; padding: 0.4rem; text-align: center;
    border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem;
    background: var(--bg-primary); color: var(--text-primary);
}
.go-btn { padding: 0.45rem 0.8rem; background: var(--text-secondary); color: #fff; border: none; border-radius: 8px; font-size: 0.8rem; font-weight: 600; cursor: pointer; }
.go-btn:hover { background: var(--text-primary); }

@media (max-width: 768px) {
    .filter-controls { flex-direction: column; align-items: stretch; }
    .ctrl-group { width: 100%; }
    .ctrl-select { flex: 1; }
    .export-btn { justify-content: center; }
    .pagination-container { justify-content: center; }
    .go-to-page { margin-left: 0; }
}
</style>
@endpush

@section('content')
@php
    $nameOf = fn ($n) => $n ?: 'N/A';
    $initialsOf = fn ($n) => collect(preg_split('/\s+/', trim((string) $n)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: '?';
    $labelOf = fn ($s) => strtolower($s) === 'dp' ? 'DP' : ucfirst(str_replace('-', ' ', $s));
    $statusCounts = $orders->groupBy(fn ($o) => strtolower($o->status ?? 'pending'))->map->count();
@endphp

<div class="orders-section">
    <div class="orders-header">
        <div class="orders-title-wrap">
            <h2 class="orders-title">Orders Management</h2>
            <span class="orders-count" id="ordersCount">{{ $orders->count() }} orders</span>
        </div>
        <button type="button" class="export-btn" onclick="exportOrdersCsv()">
            <iconify-icon icon="material-symbols:download"></iconify-icon>
            <span>Export Data</span>
        </button>
    </div>

    <!-- Toolbar -->
    <div class="filter-controls">
        <div class="search-box">
            <iconify-icon icon="material-symbols:search"></iconify-icon>
            <input type="text" id="searchInput" placeholder="Cari freelancer, client, atau judul...">
        </div>

        <div class="ctrl-group">
            <iconify-icon icon="material-symbols:sort"></iconify-icon>
            <select class="ctrl-select" id="sortSelect">
                <option value="date_desc">Newest First</option>
                <option value="date_asc">Oldest First</option>
                <option value="az">A-Z</option>
                <option value="za">Z-A</option>
            </select>
        </div>

        <div class="ctrl-group">
            <iconify-icon icon="material-symbols:calendar-month"></iconify-icon>
            <select class="ctrl-select" id="dateSelect">
                <option value="0">All time</option>
                <option value="7">Last 7 days</option>
                <option value="30">Last 30 days</option>
                <option value="90">Last 90 days</option>
            </select>
        </div>

        <div class="ctrl-group">
            <iconify-icon icon="material-symbols:payments"></iconify-icon>
            <select class="ctrl-select" id="paymentSelect">
                <option value="all">Semua pembayaran</option>
                <option value="paid">Paid</option>
                <option value="dp">DP</option>
                <option value="unpaid">Unpaid</option>
            </select>
        </div>
    </div>

    <!-- Status Order tabs -->
    <div class="status-tabs" id="statusTabs">
        <button type="button" class="status-tab active" data-status="all">Semua <span class="tab-count">{{ $orders->count() }}</span></button>
        @foreach($statusCounts as $status => $count)
            <button type="button" class="status-tab" data-status="{{ $status }}">{{ $labelOf($status) }} <span class="tab-count">{{ $count }}</span></button>
        @endforeach
    </div>

    <div class="orders-table-container">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Freelancer</th>
                    <th>Client</th>
                    <th>Title</th>
                    <th>Status Order</th>
                    <th>Status Payment</th>
                    <th>Report</th>
                    <th>Deadline</th>
                </tr>
            </thead>
            <tbody id="ordersTableBody">
                @foreach($orders as $order)
                    @php
                        $freelancer = $nameOf($order->offer->job->freelancer->name ?? null);
                        $client = $nameOf($order->offer->client->name ?? null);
                        $title = $nameOf($order->offer->job->title ?? null);
                        $statusKey = strtolower(str_replace(' ', '-', $order->status ?? 'pending'));
                        $payKey = $order->amount_paid >= $order->amount ? 'paid' : ($order->amount_paid > 0 ? 'dp' : 'unpaid');
                    @endphp
                    <tr data-freelancer="{{ $freelancer }}"
                        data-client="{{ $client }}"
                        data-title="{{ $title }}"
                        data-status="{{ $statusKey }}"
                        data-payment="{{ $payKey }}"
                        data-created="{{ optional($order->created_at)->timestamp ?? 0 }}"
                        data-deadline="{{ $order->deadline ? date('j F Y', strtotime($order->deadline)) : 'N/A' }}">
                        <td>
                            <div class="person-cell">
                                <span class="person-avatar freelancer">{{ $initialsOf($freelancer) }}</span>
                                <span class="person-name">{{ $freelancer }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="person-cell">
                                <span class="person-avatar client">{{ $initialsOf($client) }}</span>
                                <span class="person-name">{{ $client }}</span>
                            </div>
                        </td>
                        <td class="order-title">{{ $title }}</td>
                        <td><span class="status-badge {{ $statusKey }}">{{ $labelOf($statusKey) }}</span></td>
                        <td><span class="status-badge {{ $payKey }}">{{ $labelOf($payKey) }}</span></td>
                        <td>
                            @if($order->has_report ?? false)
                                <button class="report-btn">Detail Report</button>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td class="deadline-cell">
                            @if($order->deadline)
                                <iconify-icon icon="material-symbols:event"></iconify-icon>{{ date('j F Y', strtotime($order->deadline)) }}
                            @else
                                <span class="muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="empty-state" id="emptyState">
            <iconify-icon icon="material-symbols:inbox"></iconify-icon>
            <p id="emptyText">Belum ada order.</p>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
        <div class="pagination-info" id="paginationInfo"></div>
        <div class="pagination-controls" id="paginationControls"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const PAGE_SIZE = 10;
    const tbody = document.getElementById('ordersTableBody');
    const allRows = Array.from(tbody.querySelectorAll('tr'));
    const state = { search: '', status: 'all', payment: 'all', days: 0, sort: 'date_desc', page: 1 };
    let filtered = allRows.slice();

    const $ = id => document.getElementById(id);

    function applyFilters() {
        const q = state.search.toLowerCase().trim();
        const now = Date.now() / 1000;

        filtered = allRows.filter(row => {
            const d = row.dataset;
            if (state.status !== 'all' && d.status !== state.status) return false;
            if (state.payment !== 'all' && d.payment !== state.payment) return false;
            if (state.days > 0 && (now - Number(d.created)) > state.days * 86400) return false;
            if (q && !(`${d.freelancer} ${d.client} ${d.title}`.toLowerCase().includes(q))) return false;
            return true;
        });

        filtered.sort((a, b) => {
            switch (state.sort) {
                case 'az': return a.dataset.title.localeCompare(b.dataset.title);
                case 'za': return b.dataset.title.localeCompare(a.dataset.title);
                case 'date_asc': return Number(a.dataset.created) - Number(b.dataset.created);
                default: return Number(b.dataset.created) - Number(a.dataset.created);
            }
        });

        state.page = 1;
        render();
    }

    function render() {
        const total = filtered.length;
        const pages = Math.max(1, Math.ceil(total / PAGE_SIZE));
        state.page = Math.min(Math.max(1, state.page), pages);
        const start = (state.page - 1) * PAGE_SIZE;
        const visible = new Set(filtered.slice(start, start + PAGE_SIZE));

        // urutan DOM mengikuti hasil sort
        filtered.forEach(r => tbody.appendChild(r));
        allRows.forEach(r => { r.style.display = visible.has(r) ? '' : 'none'; });

        $('ordersCount').textContent = total + ' orders';
        $('emptyState').style.display = total === 0 ? 'block' : 'none';
        $('emptyText').textContent = allRows.length === 0 ? 'Belum ada order.' : 'Tidak ada order yang cocok dengan filter.';

        const from = total === 0 ? 0 : start + 1;
        const to = Math.min(start + PAGE_SIZE, total);
        $('paginationInfo').innerHTML = `Showing <strong>${from} to ${to}</strong> of <strong>${total}</strong> entries`;

        renderPagination(pages);
    }

    function renderPagination(pages) {
        const box = $('paginationControls');
        box.innerHTML = '';
        const btn = (label, page, opts = {}) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pagination-btn' + (opts.active ? ' active' : '');
            b.textContent = label;
            b.disabled = !!opts.disabled;
            b.addEventListener('click', () => { state.page = page; render(); });
            box.appendChild(b);
        };
        const gap = () => { const s = document.createElement('span'); s.className = 'page-gap'; s.textContent = '…'; box.appendChild(s); };

        btn('← Previous', state.page - 1, { disabled: state.page === 1 });

        const list = [];
        for (let p = 1; p <= pages; p++) {
            if (p === 1 || p === pages || Math.abs(p - state.page) <= 1) list.push(p);
        }
        let prev = 0;
        list.forEach(p => {
            if (p - prev > 1) gap();
            btn(String(p), p, { active: p === state.page });
            prev = p;
        });

        btn('Next →', state.page + 1, { disabled: state.page === pages });

        if (pages > 1) {
            const wrap = document.createElement('div');
            wrap.className = 'go-to-page';
            wrap.innerHTML = '<span>Go to page</span><input type="number" min="1" max="' + pages + '" placeholder="' + state.page + '"><button type="button" class="go-btn">Go</button>';
            const input = wrap.querySelector('input');
            const go = () => { const v = parseInt(input.value, 10); if (v) { state.page = v; render(); } };
            wrap.querySelector('button').addEventListener('click', go);
            input.addEventListener('keydown', e => { if (e.key === 'Enter') go(); });
            box.appendChild(wrap);
        }
    }

    // Ekspor baris hasil filter ke CSV
    window.exportOrdersCsv = function () {
        const esc = v => '"' + String(v).replace(/"/g, '""') + '"';
        const lines = [['Freelancer', 'Client', 'Title', 'Status Order', 'Status Payment', 'Deadline'].map(esc).join(',')];
        filtered.forEach(r => {
            const d = r.dataset;
            lines.push([d.freelancer, d.client, d.title, d.status, d.payment, d.deadline].map(esc).join(','));
        });
        const blob = new Blob(['\ufeff' + lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'orders-' + new Date().toISOString().slice(0, 10) + '.csv';
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(a.href);
    };

    // Events
    let timer;
    $('searchInput').addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(() => { state.search = this.value; applyFilters(); }, 200);
    });
    $('sortSelect').addEventListener('change', function () { state.sort = this.value; applyFilters(); });
    $('dateSelect').addEventListener('change', function () { state.days = parseInt(this.value, 10); applyFilters(); });
    $('paymentSelect').addEventListener('change', function () { state.payment = this.value; applyFilters(); });
    document.querySelectorAll('#statusTabs .status-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('#statusTabs .status-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            state.status = this.dataset.status;
            applyFilters();
        });
    });

    applyFilters();
})();
</script>
@endpush
