{{-- 
    Halaman Pesanan Saya (Client)
    Menampilkan daftar pesanan client dengan filter status dan modal pembayaran.
--}}
@extends('layouts.app')

@section('title', 'Order - SkillMatch')

@section('page-title', 'Order')

@section('navigation')
<a href="{{ route('client.dashboard') }}" class="nav-item {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
    <div class="nav-icon"><iconify-icon icon="material-symbols:dashboard"></iconify-icon></div>
    <span class="nav-text">Dashboard</span>
</a>
<a href="{{ route('client.chat') }}" class="nav-item {{ request()->routeIs('client.chat') ? 'active' : '' }}">
    <div class="nav-icon"><iconify-icon icon="material-symbols:chat"></iconify-icon></div>
    <span class="nav-text">Chat</span>
    <span class="nav-badge" id="chat-badge" style="{{ ($unreadChatCount ?? 0) > 0 ? '' : 'display: none;' }}">{{ $unreadChatCount ?? 0 }}</span>
</a>
<a href="{{ route('client.order') }}" class="nav-item {{ request()->routeIs('client.order') ? 'active' : '' }}">
    <div class="nav-icon"><iconify-icon icon="material-symbols:list-alt"></iconify-icon></div>
    <span class="nav-text">Orders</span>
</a>
@endsection

@push('styles')
<style>
    .orders-section { background: var(--bg-primary); border-radius: 16px; padding: 2rem; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); color: var(--text-primary); }
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color); }
    .section-title { font-size: 1.8rem; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 0.75rem; }
    .section-title iconify-icon { font-size: 2rem; color: var(--primary-color); }
    
    .filter-buttons { display: flex; gap: 0.5rem; flex-wrap: wrap; }
    .filter-btn { padding: 0.5rem 1rem; border: 1px solid var(--border-color); background: var(--bg-primary); color: var(--text-secondary); border-radius: 8px; font-size: 0.85rem; font-weight: 500; cursor: pointer; transition: all 0.2s ease; }
    .filter-btn.active { background: var(--primary-color); color: #ffffff; border-color: var(--primary-color); }

    .orders-grid { display: grid; gap: 1.5rem; }
    .order-card { background: var(--bg-primary); border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; transition: all 0.3s ease; position: relative; color: var(--text-primary); }
    .order-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: var(--primary-color); }

    .order-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; }
    .order-date { font-weight: 600; color: var(--text-primary); }
    .text-muted { color: var(--text-secondary) !important; }
    .order-content .h5 { color: var(--text-primary); font-size: 1.15rem; font-weight: 700; margin-bottom: 0.25rem; }
    
    .order-status { padding: 0.4rem 0.8rem; border-radius: 15px; font-size: 0.75rem; font-weight: 600; text-transform: capitalize; }
    .status-paid, .status-completed { background: rgba(34, 197, 94, 0.15); color: #10b981; border: 1px solid rgba(34, 197, 94, 0.3); }
    .status-dp { background: rgba(251, 191, 36, 0.15); color: #f59e0b; border: 1px solid rgba(251, 191, 36, 0.3); }
    .status-failed, .status-unpaid, .status-pending { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }

    .order-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color); }
    .order-actions { display: flex; gap: 0.5rem; align-items: center; }
    .order-footer .text-primary { color: var(--primary-color) !important; font-weight: 700; }
    
    .action-btn { padding: 0.6rem 1rem; border-radius: 8px; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; text-decoration: none; border: none; transition: 0.2s; }
    .btn-details { background: var(--bg-muted); color: var(--text-primary); border: 1px solid var(--border-color); }
    .btn-details:hover { background: var(--border-color); color: var(--text-primary); }
    .btn-pay { background: var(--primary-color); color: #ffffff; }
    .btn-pay:hover { background: var(--primary-hover); }

    /* MODAL SLIDER */
    .custom-modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.65); align-items: center; justify-content: center; backdrop-filter: blur(4px); }
    .modal-content { background: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color); padding: 2.5rem; border-radius: 24px; width: 95%; max-width: 480px; position: relative; box-shadow: var(--shadow-lg); animation: slideUp 0.3s ease; }
    .modal-content h3 { color: var(--text-primary); }
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    .range-container { margin: 2rem 0; text-align: center; }
    .range-value { font-size: 3.5rem; font-weight: 800; color: var(--primary-color); line-height: 1; }
    input[type=range] { width: 100%; height: 8px; border-radius: 5px; background: var(--bg-muted); outline: none; -webkit-appearance: none; margin-top: 20px; }
    input[type=range]::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 24px; height: 24px; border-radius: 50%; background: var(--primary-color); cursor: pointer; border: 4px solid var(--bg-primary); box-shadow: 0 0 10px rgba(0,0,0,0.2); }

    .summary-payment { background: var(--bg-muted); border-radius: 16px; padding: 1.25rem; margin-bottom: 1.5rem; border: 1px solid var(--border-color); color: var(--text-primary); }
    .summary-total { border-top: 1px solid var(--border-color); margin-top: 0.75rem; padding-top: 0.75rem; font-weight: 700; color: var(--text-primary); font-size: 1.1rem; display: flex; justify-content: space-between; }
    .close-modal { position: absolute; top: 1.25rem; right: 1.25rem; cursor: pointer; font-size: 1.5rem; color: var(--text-muted); }
    .close-modal:hover { color: var(--text-primary); }
</style>
@endpush

@section('content')
<div class="orders-section">
    <div class="section-header">
        <h1 class="section-title">
            <iconify-icon icon="material-symbols:list-alt"></iconify-icon>
            My Orders
        </h1>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="paid">Paid</button>
            <button class="filter-btn" data-filter="dp">DP</button>
            <button class="filter-btn" data-filter="pending">Pending</button>
        </div>
    </div>

    <div class="orders-grid" id="orderGrid">
        @forelse($orders as $orderItem)
            @php $remaining = $orderItem->amount - $orderItem->amount_paid; @endphp
            
            <div class="order-card" data-status="{{ $orderItem->status }}">
                <div class="order-header">
                    <div>
                        <div class="order-date">{{ $orderItem->created_at->format('d M Y') }}</div>
                        <div class="text-muted small">{{ $orderItem->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="order-status status-{{ $orderItem->status }}">{{ ucfirst($orderItem->status) }}</div>
                </div>

                <div class="order-content">
                    <div class="h5 mt-1">{{ $orderItem->offer->title ?? 'Untitled Project' }}</div>
                    <div class="text-muted small">Total Project: Rp{{ number_format($orderItem->amount, 0, ',', '.') }}</div>
                </div>

                <div class="order-footer">
                    <div>
                        <div class="h4 mb-0 text-primary">Sisa: Rp{{ number_format($remaining, 0, ',', '.') }}</div>
                    </div>
                    
                    <div class="order-actions">
                        {{-- TOMBOL KE HALAMAN DETAIL (Invoice) --}}
                        <a href="{{ route('milestones.showByOrder', $orderItem->id) }}" class="action-btn btn-details">
                            <iconify-icon icon="material-symbols:visibility"></iconify-icon> Detail
                        </a>

                        {{-- TOMBOL BAYAR / DP --}}
                        @if($remaining > 0)
                            <button type="button" class="action-btn btn-pay" 
                                onclick="openPaymentModal('{{ $orderItem->id }}', {{ $remaining }}, '{{ route('client.order.pay', $orderItem->id) }}')">
                                <iconify-icon icon="material-symbols:payments"></iconify-icon> 
                                {{ $orderItem->status === 'dp' ? 'Pelunasan' : 'Bayar / DP' }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <iconify-icon icon="material-symbols:inbox" style="font-size: 3rem; color: #cbd5e1;"></iconify-icon>
                <p class="mt-2 text-muted">Belum ada pesanan.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- MODAL PEMBAYARAN SLIDER --}}
<div id="paymentModal" class="custom-modal"> {{-- Modal untuk mengatur nominal pembayaran --}}
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h3 style="font-weight: 800; text-align: center; margin-bottom: 0;">Atur Pembayaran</h3>
        
        <div class="range-container">
            <div class="range-value"><span id="percentLabel">100</span>%</div>
            <div style="color: #64748b; font-size: 0.9rem; margin-top: 5px;">Tentukan persentase DP (10% - 100%)</div>
            {{-- Slider Persentase Pembayaran --}}
            <input type="range" id="percentSlider" min="10" max="100" step="10" value="100" oninput="updatePaymentInfo(this.value)">
        </div>

        <div class="summary-payment">
            <div style="display:flex; justify-content:space-between; font-size:0.9rem; color:#64748b; margin-bottom:0.5rem;">
                <span>Sisa Tagihan</span>
                <span id="modalRemainingText">Rp0</span>
            </div>
            <div class="summary-total">
                <span>Akan Dibayar</span>
                <span id="modalPayableText" style="color: #38C1B9;">Rp0</span>
            </div>
        </div>

        <form id="modalPaymentForm" method="POST">
            @csrf
            <input type="hidden" name="payment_method" value="Manual Transfer">
            <input type="hidden" id="modalAmountInput" name="amount" value="">
            
            <button type="submit" class="action-btn btn-pay" style="width: 100%; justify-content: center; padding: 1.2rem; font-size: 1rem; border-radius: 12px;">
                Konfirmasi & Bayar
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let activeRemaining = 0;

    // Fungsi Buka Modal
    function openPaymentModal(orderId, remaining, actionUrl) {
        activeRemaining = remaining;
        document.getElementById('modalPaymentForm').action = actionUrl;
        document.getElementById('modalRemainingText').innerText = 'Rp' + remaining.toLocaleString('id-ID');
        
        const slider = document.getElementById('percentSlider');
        slider.value = 100;
        updatePaymentInfo(100);

        document.getElementById('paymentModal').style.display = 'flex';
    }

    // Fungsi Update Nominal saat Slider Digeser
    function updatePaymentInfo(percent) { // Menghitung jumlah bayar berdasarkan slider percent
        document.getElementById('percentLabel').innerText = percent;
        let amountToPay = Math.floor((percent / 100) * activeRemaining);
        
        // Minimal Rp 1.000 (Safety check)
        if(amountToPay < 1000 && activeRemaining >= 1000) amountToPay = 1000;

        document.getElementById('modalAmountInput').value = amountToPay;
        document.getElementById('modalPayableText').innerText = 'Rp' + amountToPay.toLocaleString('id-ID');
    }

    function closeModal() {
        document.getElementById('paymentModal').style.display = 'none';
    }

    // Close on Outside Click
    window.onclick = function(e) {
        if (e.target == document.getElementById('paymentModal')) closeModal();
    }

    // Filter Logic
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            document.querySelectorAll('.order-card').forEach(card => {
                if(filter === 'all' || card.getAttribute('data-status') === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush