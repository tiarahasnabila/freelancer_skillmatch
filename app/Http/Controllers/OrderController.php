<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Mengambil semua order milik client
    public function clientIndex()
    {
        $clientId = Auth::id();
        $orders = Order::whereHas('offer', function ($q) use ($clientId) {
            $q->where('client_id', $clientId);
        })
        ->with(['offer.job.freelancer'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('order.client.order', compact('orders'));
    }

    // Mengambil semua order milik freelancer
    public function freelancerIndex()
    {
        $freelancerId = Auth::id();
        $orders = Order::whereHas('offer', function ($q) use ($freelancerId) {
            $q->where('freelancer_id', $freelancerId);
        })
        ->with(['offer.job', 'offer.client'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('dashboard.freelancer.index', compact('orders'));
    }

    // Fallback index berdasarkan role
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'freelancer') {
            return $this->freelancerIndex();
        } elseif ($user->role === 'client') {
            return $this->clientIndex();
        }
        abort(403);
    }

    // Detail Order - TETAP ADA & DIPERBAIKI
    public function show(Order $order)
    {
        $user = Auth::user();
        
        // Cek akses Freelancer
        if ($user->role === 'freelancer' && $order->offer->freelancer_id === $user->id) {
            return view('order.freelancer.show', compact('order'));
        }

        // Cek akses Client
        if ($user->role === 'client' && $order->offer->client_id === $user->id) {
            // Karena view client menggunakan loop $orders, kita kirim dalam bentuk collection
            return view('order.client.order', ['orders' => collect([$order])]);
        }

        abort(403);
    }

    // Form Pembayaran
    public function showPayment(Order $order)
    {
        $order->load(['offer.job.freelancer', 'offer.client']);
        
        if (Auth::id() !== $order->offer->client_id) {
            abort(403, 'Unauthorized');
        }
        
        return view('payments.client', compact('order'));
    }

    /**
     * LOGIKA PEMBAYARAN: BISA DP / BISA FULL
     */
    public function pay(Request $request, Order $order)
    {
        if (Auth::id() !== $order->offer->client_id) {
            abort(403, 'Unauthorized');
        }
        
        // Hitung sisa yang harus dibayar
        $remainingBalance = $order->amount - $order->amount_paid;

        $request->validate([
            // Amount maksimal adalah sisa saldo yang belum dibayar
            'amount' => 'required|numeric|min:1|max:' . $remainingBalance,
            'payment_method' => 'required|string',
        ], [
            'amount.max' => 'Pembayaran tidak boleh melebihi sisa tagihan (Maks: Rp' . number_format($remainingBalance) . ')'
        ]);

        // 1. Update jumlah yang dibayar
        $order->amount_paid += $request->amount;
        $order->payment_method = $request->payment_method;

        // 2. Logic Perubahan Status
        if ($order->amount_paid >= $order->amount) {
            $order->status = 'paid'; // Lunas
        } else {
            $order->status = 'dp'; // Masih ada sisa (DP)
        }

        $order->save();

        return redirect()->route('client.order')
            ->with('success', 'Pembayaran Rp' . number_format($request->amount) . ' berhasil. Status saat ini: ' . strtoupper($order->status));
    }

    // Alias untuk pay agar sinkron dengan web.php
    public function processPayment(Request $request, Order $order)
    {
        return $this->pay($request, $order);
    }

    public function makePayment(Request $request, Order $order)
    {
        return $this->pay($request, $order);
    }

    public function adminIndex()
    {
        $orders = Order::with(['offer.job.freelancer', 'offer.client'])->get();
        return view('order.admin.orders', compact('orders'));
    }

    public function cancel(Order $order)
    {
        if (Auth::id() !== $order->offer->client_id) {
            abort(403);
        }

        // Mencegah pembatalan jika sudah ada uang masuk
        if ($order->amount_paid > 0) {
            return back()->with('error', 'Order yang sudah dibayar (DP) tidak bisa dibatalkan.');
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('client.order')->with('success', 'Order dibatalkan.');
    }
}