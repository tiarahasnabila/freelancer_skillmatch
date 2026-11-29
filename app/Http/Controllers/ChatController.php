<?php

namespace App\Http\Controllers;

use App\Events\Example;
use App\Models\Chat;
use App\Models\Notification;
use App\Models\Message;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\MessageSent;
use App\Events\NotificationSent;
use App\Models\Job;

class ChatController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth'); // pastikan user sudah login
    }

    public function index(Request $request)
    {
        $userId = Auth::id();

        $chats = Chat::where('client_id', $userId)
                    ->orWhere('freelancer_id', $userId)
                    ->with(['client.profile', 'freelancer.profile', 'messages' => function ($q) {
                        $q->latest()->limit(1);
                    }])
                    ->orderBy('updated_at', 'desc')
                    ->get();

        // Ambil semua job milik freelancer login
        $availableJobs = Job::where('freelancer_id', $userId)->get();

        // Ambil chat aktif berdasarkan parameter
        $chatId = $request->get('chat_id');
        $activeChat = null;
        
        if ($chatId) {
            $activeChat = Chat::with([
                'messages.sender.profile',
                'client.profile',
                'freelancer.profile',
                'job'
            ])->find($chatId);
        } elseif ($chats->first()) {
            $activeChat = Chat::with([
                'messages.sender.profile', 
                'client.profile',
                'freelancer.profile',
                'job'
            ])->find($chats->first()->id);
        }

        // Jika ada chat aktif, tandai semua pesan yang belum dibaca sebagai sudah dibaca
        if ($activeChat) {
            $activeChat->messages()
                ->where('sender_id', '!=', $userId)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            Notification::where('user_id', $userId)
                ->where('type', 'message')
                ->where('link_url', 'like', '%' . $activeChat->id . '%')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('chat.index', compact('chats', 'activeChat', 'availableJobs'));
    }

    public function show(Chat $chat)
    {
        $chat->messages()
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        Notification::where('user_id', Auth::id())
            ->where('type', 'message')
            ->where('link_url', 'like', '%' . $chat->id . '%')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $chat->messages()
                         ->with('sender.profile')
                         ->orderBy('created_at')
                         ->get();

        // Ambil semua offers antara client dan freelancer ini
        $offers = Offer::where(function($query) use ($chat) {
                    $query->where('client_id', $chat->client_id)
                          ->where('freelancer_id', $chat->freelancer_id);
                })
                ->orWhere(function($query) use ($chat) {
                    $query->where('client_id', $chat->freelancer_id)
                          ->where('freelancer_id', $chat->client_id);
                })
                ->with(['job', 'freelancer.profile', 'client.profile'])
                ->orderBy('created_at')
                ->get();

        $job = $chat->job;
        
        // Tentukan lawan chat (bukan user login)
        $user = Auth::id() == $chat->client_id ? $chat->freelancer : $chat->client;

        return view('chat.show', compact('chat', 'messages', 'offers', 'user', 'job'));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:users,id',
            'freelancer_id' => 'required|exists:users,id',
            'offer_id' => 'nullable|exists:offers,id',
            'job_id' => 'required|exists:jobs,id',
        ]);

        // 1. Cari chat hanya berdasarkan client dan freelancer (TANPA job_id)
        // Ini memastikan hanya ada 1 ruang chat antara 2 orang tersebut selamanya.
        $chat = Chat::firstOrCreate([
            'client_id' => $request->client_id,
            'freelancer_id' => $request->freelancer_id,
        ], [
            'job_id' => $request->job_id, // Default job_id jika baru pertama kali dibuat
            'offer_id' => $request->offer_id,
        ]);

        // 2. Ambil data Job dari database untuk konten pesan
        $job = Job::find($request->job_id);
        // 3. SELALU kirim pesan otomatis setiap kali tombol diklik (meskipun chat sudah ada)
        // Agar Freelancer tahu Client sedang menanyakan project yang mana.
        Message::create([
            'chat_id' => $chat->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $request->freelancer_id,
            'content' => "Halo, saya tertarik dengan jasa Anda : " . ($job->title ?? 'Untitled'),
        ]);
        
        // 4. Update job_id di tabel chat agar context chat merujuk ke job TERBARU
        $chat->update(['job_id' => $request->job_id]);
        
        // 5. Update timestamp agar chat ini naik ke posisi paling atas di daftar chat list
        $chat->touch(); 

        $role = Auth::user()->role; // 'client' atau 'freelancer'
        
        // Redirect ke halaman chat index dengan parameter chat_id dan trigger popup
        return redirect()->route($role . '.chat', ['chat_id' => $chat->id])->with('show_price_popup', true);
    }

    public function storeMessage(Request $request, Chat $chat)
{
    // Jika request datang dari AJAX (fetch / axios / chat.js), arahkan ke fungsi sendMessage
    if ($request->expectsJson() || $request->ajax() || $request->wantsJson() || $request->isJson()) {
        return $this->sendMessage($request, $chat);
    }

    // Jika request datang dari form biasa (refresh halaman)
    $request->validate(['content' => 'required|string|max:2000']);

    $receiverId = ($chat->client_id === Auth::id()) ? $chat->freelancer_id : $chat->client_id;

    $message = Message::create([
        'chat_id' => $chat->id,
        'sender_id' => Auth::id(),
        'receiver_id' => $receiverId,
        'content' => $request->input('content'),
    ]);

    $chat->touch();
    $message->load('sender.profile');
    broadcast(new MessageSent($message));

    $notification = Notification::create([
        'user_id'  => $receiverId,
        'type'     => 'message',
        'content'  => Auth::user()->name . ' mengirim pesan baru',
        'link_url' => route('chat.show', $chat->id),
    ]);
    broadcast(new NotificationSent($notification));

    return back()->with('success', 'Pesan berhasil dikirim');
}

    public function sendMessage(Request $request, Chat $chat)
{
    $request->validate([
        'content' => 'required|string|max:2000',
    ]);

    $receiverId = $chat->client_id == Auth::id() ? $chat->freelancer_id : $chat->client_id;

    $message = Message::create([
        'chat_id'     => $chat->id,
        'sender_id'   => Auth::id(),
        'receiver_id' => $receiverId,
        'content'     => $request->input('content'),
    ]);

    $chat->touch();
    $message->load('sender.profile');

    // broadcast ini akan mengirim data ke Reverb untuk semua partisipan di chat
    broadcast(new MessageSent($message));

    // Notifikasi ke lawan chat
    $notification = Notification::create([
        'user_id'  => $receiverId,
        'type'     => 'message',
        'content'  => Auth::user()->name . ' mengirim pesan baru',
        'link_url' => route('chat.show', $chat->id),
    ]);
    broadcast(new NotificationSent($notification));

    return response()->json([
        'success' => true,
        'message' => $message
    ]);
}

    public function markAsRead(Message $message)
    {
        if (is_null($message->read_at)) {
            $message->update(['read_at' => now()]);
        }

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back();
    }
}
