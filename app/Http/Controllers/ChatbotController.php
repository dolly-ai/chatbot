<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Chat;
use App\Models\Message;

class ChatbotController extends Controller
{
    // Middleware untuk memastikan hanya user yang login yang bisa akses
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Menampilkan halaman chat
    public function index()
    {
        // Hanya ambil chat yang dimiliki oleh user yang sedang login
        $chat = auth()->user()->chats()->latest()->first();
        return view('chat', compact('chat'));
    }

    // Memproses pesan dari user
    public function chat(Request $request)
    {
        $userMessage = trim($request->input('message'));

        try {
            $chat = $this->getOrCreateChat($userMessage);
            session(['active_chat_id' => $chat->id]);

            Message::create([
                'chat_id' => $chat->id,
                'role' => 'user',
                'content' => $userMessage,
            ]);

            $historyForApi = $chat->messages()->get(['role', 'content'])->toArray();

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.groq.api_key'),
                'Content-Type' => 'application/json',
            ])->post(config('services.groq.url'), [
                'model' => config('services.groq.model'),
                'messages' => $historyForApi,
                'temperature' => 0.7,
                'max_tokens' => 1024,
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['choices'][0]['message']['content'])) {
                $botReply = $responseData['choices'][0]['message']['content'];
                Message::create([
                    'chat_id' => $chat->id,
                    'role' => 'assistant',
                    'content' => $botReply,
                ]);
            } else {
                Log::error('Groq API Error: ' . $response->body());
                $botReply = 'Maaf, saya sedang mengalami sedikit masalah. Coba lagi ya.';
            }

        } catch (\Exception $e) {
            Log::error('Chatbot Exception: ' . $e->getMessage());
            $botReply = 'Maaf, terjadi kesalahan koneksi. Silakan coba beberapa saat lagi.';
        }

        return response()->json(['reply' => $botReply]);
    }

    public function clearChat()
    {
        $chatId = session('active_chat_id');
        if ($chatId) {
            // Pastikan chat yang dihapus milik user yang sedang login
            $chat = auth()->user()->chats()->find($chatId);
            if ($chat) {
                $chat->messages()->delete();
                $chat->delete();
            }
            session()->forget('active_chat_id');
        }
        return response()->json(['status' => 'success']);
    }

    private function getOrCreateChat($firstMessage)
    {
        $chatId = session('active_chat_id');
        if ($chatId) {
            // Cari chat yang milik user dan sesuai dengan session
            $chat = auth()->user()->chats()->find($chatId);
            if ($chat) {
                return $chat;
            }
        }

        // Buat chat baru dan hubungkan dengan user yang sedang login
        return auth()->user()->chats()->create([
            'title' => substr($firstMessage, 0, 50) . (strlen($firstMessage) > 50 ? '...' : '')
        ]);
    }
}