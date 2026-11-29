{{-- 
    Halaman Pembayaran (Client)
    Menampilkan opsi pembayaran (DP/Full) dan metode pembayaran.
--}}
@extends('layouts.app')

@section('title', 'Payment Detail - SkillMatch')

@section('page-title', 'Payment Detail')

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
    .payment-container { max-width: 600px; margin: 2rem auto; background: white; border-radius: 20px; padding: 2.5rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; }
    
    /* Option Cards */
    .option-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 2rem; }
    .option-card { 
        border: 2px solid #e2e8f0; border-radius: 12px; padding: 1rem; text-align: center; cursor: pointer; transition: 0.3s;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .option-card.active { border-color: #38C1B9; background: #f0fdfa; transform: translateY(-3px); box-shadow: 0 4px 12px rgba(56, 193, 185, 0.2); }
    .option-card .percent { font-size: 1.25rem; font-weight: 800; color: #1e293b; }
    .option-card.active .percent { color: #38C1B9; }
    .option-card .label { font-size: 0.75rem; color: #64748b; margin-top: 4px; }

    /* Info Box */
    .summary-box { background: #1e293b; border-radius: 15px; padding: 1.5rem; color: white; margin-bottom: 2rem; }
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 0.5rem; opacity: 0.8; font-size: 0.9rem; }
    .summary-total { border-top: 1px solid rgba(255,255,255,0.1); margin-top: 1rem; padding-top: 1rem; display: flex; justify-content: space-between; font-weight: 700; font-size: 1.1rem; }

    .method-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; margin-top: 1rem; }
    .method-item { border: 1px solid #e2e8f0; border-radius: 10px; padding: 0.75rem; text-align: center; cursor: pointer; }
    .method-item.selected { border-color: #38C1B9; background: #f0fdfa; color: #38C1B9; font-weight: 600; }

    .btn-pay { width: 100%; background: #38C1B9; color: white; padding: 1.25rem; border: none; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 1.5rem; transition: 0.2s; }
    .btn-pay:hover { background: #2da89f; }
    
    .custom-amount-section { display: none; margin-top: 1.5rem; padding: 1rem; background: #f8fafc; border-radius: 10px; }
    .back-button { display: inline-flex; align-items: center; gap: 0.5rem; color: #64748b; text-decoration: none; margin-bottom: 1.5rem; }
</style>
@endpush

@section('content')
<div class="payment-container">
    <a href="{{ route('client.order') }}" class="back-button">
        <iconify-icon icon="material-symbols:arrow-back"></iconify-icon> Kembali
    </a>

    <div class="payment-header">
        <h2 style="font-weight: 800; color: #1e293b; margin-bottom: 0;">Pilih Opsi Pembayaran</h2>
        <p style="color: #64748b; margin-top: 5px;">Order #{{ $order->id }} - {{ $order->offer->title }}</p>
    </div>

    @php $remaining = $order->amount - $order->amount_paid; @endphp

    <div class="option-grid">
        <div class="option-card" onclick="selectOption(30, this)">
            <span class="percent">30%</span>
            <span class="label">DP Awal</span>
        </div>
        <div class="option-card" onclick="selectOption(50, this)">
            <span class="percent">50%</span>
            <span class="label">Setengah</span>
        </div>
        <div class="option-card active" onclick="selectOption(100, this)">
            <span class="percent">Full</span>
            <span class="label">Pelunasan</span>
        </div>
    </div>

    <div class="summary-box">
        <div class="summary-row">
            <span>Total Tagihan</span>
            <span>Rp{{ number_format($remaining, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row" id="row-percent">
            <span>Persentase terpilih</span>
            <span id="txt-percent">100%</span>
        </div>
        <div class="summary-total">
            <span>Jumlah yang akan dibayar</span>
            <span id="display-amount">Rp{{ number_format($remaining, 0, ',', '.') }}</span>
        </div>
    </div>

    <form id="paymentForm" action="{{ route('order.processPayment', $order->id) }}" method="POST">
        @csrf
        
        <input type="number" id="amount" name="amount" value="{{ $remaining }}" style="display:none">

        <div class="form-group">
            <label style="font-weight: 600; font-size: 0.9rem; color: #1e293b;">Pilih Metode Pembayaran</label>
            <div class="method-grid">
                <div class="method-item selected" onclick="setMethod('Transfer Bank', this)">Bank</div>
                <div class="method-item" onclick="setMethod('E-Wallet', this)">E-Wallet</div>
                <div class="method-item" onclick="setMethod('QRIS', this)">QRIS</div>
            </div>
            <input type="hidden" id="payment_method" name="payment_method" value="Transfer Bank">
        </div>

        <button type="submit" class="btn-pay">Konfirmasi Pembayaran</button>
    </form>
</div>

{{-- Script untuk menghitung nominal pembayaran berdasarkan persentase --}}
<script>
    const remainingBalance = {{ $remaining }};
    const amountInput = document.getElementById('amount');
    const displayAmount = document.getElementById('display-amount');
    const txtPercent = document.getElementById('txt-percent');

    function selectOption(percent, element) {
        // Update UI Cards
        document.querySelectorAll('.option-card').forEach(card => card.classList.remove('active'));
        element.classList.add('active');

        // Hitung Nominal
        let calculatedAmount = Math.floor((percent / 100) * remainingBalance);
        
        // Minimal Rp 1.000 agar tidak error di controller
        if(calculatedAmount < 1000 && remainingBalance >= 1000) calculatedAmount = 1000;

        // Update Hidden Input & Display
        amountInput.value = calculatedAmount;
        displayAmount.innerText = 'Rp' + calculatedAmount.toLocaleString('id-ID');
        txtPercent.innerText = percent + '%';
    }

    function setMethod(method, element) {
        document.querySelectorAll('.method-item').forEach(item => item.classList.remove('selected'));
        element.classList.add('selected');
        document.getElementById('payment_method').value = method;
    }

    document.getElementById('paymentForm').onsubmit = function() {
        const val = parseInt(amountInput.value);
        return confirm(`Anda memilih pembayaran sebesar Rp${val.toLocaleString('id-ID')}. Lanjutkan ke pembayaran?`);
    };
</script>
@endsection