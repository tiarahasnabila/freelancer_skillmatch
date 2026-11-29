<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Models\Milestone;
use App\Models\Offer;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Chat;
use App\Events\OfferSent;
use App\Events\NotificationSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class UserController extends Controller
{
    public function index()
    {
        //baru

        return view('dashboard.client.index');
    }

     // Client menerima offer
    public function acceptOffer($id)
    {
        $offer = Offer::findOrFail($id);

        // pastikan yang menerima offer adalah client yang dituju
        if ($offer->client_id !== Auth::id()) {
            abort(403);
        }

        // update status offer jadi accepted
        $offer->update(['status' => 'accepted']);

        // buat notifikasi untuk freelancer
        $notification = Notification::create([
            'user_id' => $offer->freelancer_id, // penerima notifikasi
            'type'    => 'offer',
            'content' => 'Offer kamu untuk job "' . ($offer->job->title ?? 'Pekerjaan') . '" telah diterima',
            'link_url'=> route('order.show', $offer->id),
        ]);
        broadcast(new NotificationSent($notification));

        // buat order baru dari offer dengn status pending
        $order = Order::create([
            'offer_id' => $offer->id,
            'amount' => $offer->final_price,
            'status' => 'pending', // default sebelum bayar
        ]);

        // Update semua milestone terkait → set start_time
        foreach ($offer->milestones as $milestone) {
            $milestone->update([
                'start_time' => now(),
            ]);
        }

        // Broadcast ke chat room agar tampilan freelancer terupdate otomatis
        $chat = Chat::where('client_id', $offer->client_id)->where('freelancer_id', $offer->freelancer_id)->first();
        if ($chat) {
            $chat->touch();
            broadcast(new OfferSent($offer, $chat->id));
        }

        // redirect ke halaman transaksi
        return redirect()->route('order.show', $order->id)
            ->with('success', 'Offer diterima, silakan lanjut ke transaksi.');
    }

    // Client menolak offer
    public function declineOffer($id)
    {
        $offer = Offer::findOrFail($id);

        if ($offer->client_id !== Auth::id()) {
            abort(403);
        }

        // ubah status jadi declined (atau rejected)
        $offer->update(['status' => 'rejected']);

        // buat notifikasi untuk freelancer
        $notification = Notification::create([
            'user_id' => $offer->freelancer_id,
            'type'    => 'offer',
            'content' => 'Offer kamu untuk job "' . ($offer->job->title ?? 'Pekerjaan') . '" ditolak oleh klien',
            'link_url'=> route('chat.index'),
        ]);
        broadcast(new NotificationSent($notification));

        // Broadcast ke chat room agar status di freelancer terupdate otomatis
        $chat = Chat::where('client_id', $offer->client_id)->where('freelancer_id', $offer->freelancer_id)->first();
        if ($chat) {
            $chat->touch();
            broadcast(new OfferSent($offer, $chat->id));
        }

        // tetap di halaman chat
        return redirect()->back()->with('info', 'Offer ditolak.');
    }
}

