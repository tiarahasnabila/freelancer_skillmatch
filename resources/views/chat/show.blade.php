{{-- 
    Halaman Percakapan Chat
    Menampilkan riwayat pesan dan input chat menggunakan Alpine.js untuk interaktivitas.
--}}
@extends('layouts.app')

@section('title', 'Chat with ' . $user->name)

@section('content')
<div class="container mx-auto px-4 py-8" 
     x-data="chatBox({ 
        authUserId: {{ auth()->id() }}, 
        chatId: {{ $chat->id }}, 
        initialMessages: {{ $messages->toJson() }},
        otherUser: {{ json_encode(['name' => $user->name, 'role' => $user->role]) }}
     })"> {{-- Inisialisasi komponen Alpine.js dengan data awal --}}
    
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col" style="height: 600px;">
            
            <div class="bg-blue-600 text-white px-6 py-4 flex items-center justify-between shadow-md">
                <div class="flex items-center space-x-3">
                    <a href="{{ route(auth()->user()->role . '.chat') }}" class="hover:text-blue-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center border-2 border-white">
                        <span class="font-bold" x-text="otherUser.name.substring(0,1)"></span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold" x-text="otherUser.name"></h2>
                        <p class="text-xs text-blue-100" x-text="otherUser.role.toUpperCase()"></p>
                    </div>
                </div>
                <div class="flex items-center text-sm">
                    <span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span>
                    Realtime Active
                </div>
            </div>

            <div x-ref="messagesContainer" class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50 scroll-smooth">
                <template x-for="message in messages" :key="message.id">
                    <div :class="parseInt(message.sender_id) === parseInt(authUserId) ? 'flex justify-end' : 'flex justify-start'">
                        <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-2xl shadow-sm relative"
                             :class="parseInt(message.sender_id) === parseInt(authUserId) ? 'bg-blue-600 text-white rounded-br-none' : 'bg-white text-gray-800 border rounded-bl-none'">
                            
                            <p class="text-sm leading-relaxed" x-text="message.content"></p>
                            
                            <div class="flex items-center justify-end space-x-1 mt-1 opacity-70">
                                <span class="text-[10px]" x-text="formatTime(message.created_at)"></span>
                                <template x-if="parseInt(message.sender_id) === parseInt(authUserId)">
                                    <svg x-show="message.status !== 'sending'" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path>
                                    </svg>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <div x-show="messages.length === 0" class="text-center py-20 text-gray-400">
                    <p>Belum ada pesan. Mulai obrolan sekarang!</p>
                </div>
            </div>

            <div class="border-t bg-white p-4">
                <form @submit.prevent="sendMessage" class="flex items-center space-x-3">
                    <div class="flex-1">
                        <input type="text"
                               x-model="newContent"
                               @keydown.enter.prevent="sendMessage"
                               placeholder="Tulis pesan..."
                               class="w-full px-4 py-2 bg-gray-100 border-none rounded-full focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                    </div>
                    <button type="submit" 
                            :disabled="!newContent.trim()"
                            class="p-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        <svg class="w-6 h-6 rotate-90" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/chat.js'])
@endpush