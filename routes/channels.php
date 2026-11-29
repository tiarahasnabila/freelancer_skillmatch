<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Chat;

/**
 * Channel Chat Private
 * * Gunakan (int) $chatId untuk memastikan tipe data konsisten
 * Pastikan model Chat memiliki kolom client_id dan freelancer_id
 */
Broadcast::channel('chat.{chatId}', function ($user, $chatId) {
    // Cari chat menggunakan ID yang di-cast ke integer
    $chat = Chat::find((int) $chatId);

    // Jika chat tidak ditemukan, otomatis tolak (403)
    if (!$chat) {
        return false;
    }

    // Pastikan ID User login cocok dengan salah satu pihak di chat tersebut
    // Kita paksa semua menjadi integer agar perbandingannya akurat
    $isClient     = (int) $user->id === (int) $chat->client_id;
    $isFreelancer = (int) $user->id === (int) $chat->freelancer_id;

    return $isClient || $isFreelancer;
});

/**
 * Channel Notifikasi Per User
 */
Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('notifications.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});