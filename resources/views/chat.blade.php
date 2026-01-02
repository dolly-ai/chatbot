<!DOCTYPE html>
<html lang="id" class="transition-colors duration-300">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chatbot dengan Groq</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dompurify@3.0.6/dist/purify.min.js"></script>
    <script>
        tailwind.config = { darkMode: 'class', }
    </script>
    <style>
        .markdown-content p { margin-bottom: 0.75rem; }
        .markdown-content p:last-child { margin-bottom: 0; }
        .markdown-content pre { background-color: #2d3748; color: #e2e8f0; padding: 1rem; border-radius: 0.5rem; overflow-x-auto; white-space: pre-wrap; }
        .markdown-content code { background-color: #4a5568; padding: 0.2rem 0.4rem; border-radius: 0.25rem; font-size: 0.875em; }
        .markdown-content pre code { background-color: transparent; padding: 0; }
        .markdown-content ul, .markdown-content ol { margin-left: 1.5rem; margin-bottom: 0.75rem; }
        .markdown-content li { margin-bottom: 0.25rem; }
        .markdown-content blockquote { border-left: 4px solid #4a5568; padding-left: 1rem; margin: 1rem 0; color: #a0aec0; }
        .dark .markdown-content pre { background-color: #1a202c; }
        .dark .markdown-content code { background-color: #2d3748; }
        .dark .markdown-content blockquote { border-left-color: #718096; color: #cbd5e0; }
        .fade-in { animation: fadeIn 0.4s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .typing-indicator { display: flex; align-items: center; padding: 12px 16px; background-color: #e5e7eb; border-radius: 18px; width: fit-content; }
        .dark .typing-indicator { background-color: #4a5568; }
        .typing-indicator span { height: 8px; width: 8px; background-color: #9ca3af; border-radius: 50%; display: inline-block; margin: 0 2px; animation: blink 1.4s infinite both; }
        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes blink { 0%, 60%, 100% { transform: scale(1); opacity: 0.5; } 30% { transform: scale(1.2); opacity: 1; } }
        .chat-area::-webkit-scrollbar { width: 6px; }
        .chat-area::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .dark .chat-area::-webkit-scrollbar-track { background: #2d3748; }
        .chat-area::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .chat-area::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    <!-- ... di dalam header, di dalam div class="flex space-x-2" ... -->

<!-- Tombol Logout -->
<a href="{{ route('logout') }}" 
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
   class="bg-white/20 hover:bg-white/30 p-2 rounded-full transition duration-300" 
   title="Keluar">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
    </svg>
</a>

<!-- Form logout tersembunyi -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 flex items-center justify-center min-h-screen font-sans">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-lg flex flex-col" style="height: 90vh; max-height: 700px;">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-800 dark:to-indigo-900 text-white p-5 rounded-t-2xl flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-4l-4 4z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold">AI Assistant</h1>
                    <p class="text-xs text-blue-100">Dipersembahkan oleh Groq</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <button id="theme-toggle" class="bg-white/20 hover:bg-white/30 p-2 rounded-full transition duration-300" title="Ganti Tema">
                    <svg id="sun-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="moon-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
                <button id="clear-chat-btn" class="bg-white/20 hover:bg-white/30 p-2 rounded-full transition duration-300" title="Obrolan Baru">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
        </div>
        <div id="chat-area" class="chat-area flex-1 p-5 space-y-4 overflow-y-auto bg-gray-50 dark:bg-gray-900">
            @if($chat)
                @foreach($chat->messages as $message)
                    <div class="flex items-start space-x-2 fade-in {{ $message->role === 'user' ? 'justify-end' : '' }}">
                        @if($message->role === 'user')
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-sm order-2">U</div>
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl p-3 max-w-xs lg:max-w-md order-1" style="border-bottom-right-radius: 4px;">
                                <p class="text-sm whitespace-pre-wrap">{{ $message->content }}</p>
                                <span class="text-xs text-blue-100 mt-1 block">{{ $message->created_at->format('H:i') }}</span>
                            </div>
                        @else
                            <div class="w-8 h-8 bg-gray-300 dark:bg-gray-600 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-sm">B</div>
                            <div class="group relative bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-2xl p-3 max-w-xs lg:max-w-md" style="border-bottom-left-radius: 4px;">
                                <div class="markdown-content text-sm message-content" data-content="{{ $message->content }}"></div>
                                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">{{ $message->created_at->format('H:i') }}</span>
                                <button onclick="copyToClipboard(this, '{{ $message->content }}')" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-200 dark:bg-gray-600 p-1 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="flex items-start space-x-2 fade-in">
                    <div class="w-8 h-8 bg-gray-300 dark:bg-gray-600 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-sm">B</div>
                    <div class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-2xl rounded-tl-none p-3 max-w-xs">
                        <p class="text-sm">Halo! Saya asisten AI yang siap membantu Anda. Ada yang bisa saya bantu hari ini?</p>
                    </div>
                </div>
            @endif
        </div>
        <div id="typing-indicator" class="px-5 pb-2 hidden">
            <div class="flex items-start space-x-2">
                <div class="w-8 h-8 bg-gray-300 dark:bg-gray-600 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-sm">B</div>
                <div class="typing-indicator">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
        <form id="chat-form" class="border-t dark:border-gray-700 p-4 flex space-x-2 bg-gray-50 dark:bg-gray-800 rounded-b-2xl">
            @csrf
            <input type="text" name="message" id="message-input" placeholder="Ketik pesan Anda..." class="flex-1 border dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" autocomplete="off" required>
            <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-700 dark:to-indigo-800 text-white rounded-full p-3 hover:shadow-lg transition duration-300 transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Render existing messages with markdown and sanitization
            document.querySelectorAll('.message-content').forEach(el => {
                const content = el.getAttribute('data-content');
                if (content) {
                    el.innerHTML = DOMPurify.sanitize(marked.parse(content));
                }
            });
            
            const chatForm = document.getElementById('chat-form'); const messageInput = document.getElementById('message-input'); const chatArea = document.getElementById('chat-area'); const typingIndicator = document.getElementById('typing-indicator'); const clearChatBtn = document.getElementById('clear-chat-btn'); const themeToggle = document.getElementById('theme-toggle'); const sunIcon = document.getElementById('sun-icon'); const moonIcon = document.getElementById('moon-icon');
            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) { document.documentElement.classList.add('dark'); sunIcon.classList.remove('hidden'); } else { moonIcon.classList.remove('hidden'); }
            chatForm.addEventListener('submit', function(e) { e.preventDefault(); const userMessage = messageInput.value.trim(); if (userMessage === '') return; appendMessage('user', userMessage); messageInput.value = ''; typingIndicator.classList.remove('hidden'); scrollToBottom();
                fetch('/chat', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }, body: JSON.stringify({ message: userMessage }) })
                .then(response => response.json()).then(data => { typingIndicator.classList.add('hidden'); appendMessage('bot', data.reply); })
                .catch(error => { console.error('Error:', error); typingIndicator.classList.add('hidden'); appendMessage('bot', 'Maaf, terjadi kesalahan. Coba lagi ya.'); }); });
            function appendMessage(sender, message) {
                const messageWrapper = document.createElement('div'); messageWrapper.classList.add('flex', 'items-start', 'space-x-2', 'fade-in');
                const timestamp = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                if (sender === 'user') {
                    messageWrapper.classList.add('justify-end');
                    messageWrapper.innerHTML = `<div class="w-8 h-8 bg-blue-500 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-sm order-2">U</div><div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl p-3 max-w-xs lg:max-w-md order-1" style="border-bottom-right-radius: 4px;"><p class="text-sm whitespace-pre-wrap">${message}</p><span class="text-xs text-blue-100 mt-1 block">${timestamp}</span></div>`;
                } else {
                    messageWrapper.innerHTML = `<div class="w-8 h-8 bg-gray-300 dark:bg-gray-600 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-sm">B</div><div class="group relative bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-2xl p-3 max-w-xs lg:max-w-md" style="border-bottom-left-radius: 4px;"><div class="markdown-content text-sm">${DOMPurify.sanitize(marked.parse(message))}</div><span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">${timestamp}</span><button onclick="copyToClipboard(this, \`${message.replace(/`/g, '\\`')}\`)" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity bg-gray-200 dark:bg-gray-600 p-1 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-500"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg></button></div>`;
                } chatArea.appendChild(messageWrapper); scrollToBottom();
            }
            function scrollToBottom() { chatArea.scrollTop = chatArea.scrollHeight; }
            window.copyToClipboard = function(button, text) { navigator.clipboard.writeText(text).then(() => { const originalHTML = button.innerHTML; button.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>'; setTimeout(() => { button.innerHTML = originalHTML; }, 2000); }); };
            clearChatBtn.addEventListener('click', function() { fetch('/clear-chat', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } }).then(() => location.reload()); });
            themeToggle.addEventListener('click', function() { if (document.documentElement.classList.contains('dark')) { document.documentElement.classList.remove('dark'); localStorage.setItem('color-theme', 'light'); moonIcon.classList.remove('hidden'); sunIcon.classList.add('hidden'); } else { document.documentElement.classList.add('dark'); localStorage.setItem('color-theme', 'dark'); sunIcon.classList.remove('hidden'); moonIcon.classList.add('hidden'); } });
        });
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>