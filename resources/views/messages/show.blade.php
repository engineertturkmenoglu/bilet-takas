@php
    $otherUserName = $conversation->otherUser()->name;
@endphp
<x-app-layout>
    <x-slot name="title">Sohbet - Bilet Takas</x-slot>
    <div class="py-6 sm:py-12" x-data="messageRoom({{ $conversation->id }}, {{ auth()->id() }}, {{ $conversation->messages->max('id') ?? 0 }}, {{ json_encode($otherUserName) }})">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('messages.index') }}" class="inline-flex items-center text-sm text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Mesajlara Dön
                </a>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <a href="{{ route('users.show', $conversation->otherUser()) }}" class="w-10 h-10 rounded-full bg-primary-100 dark:bg-primary-900/60 flex items-center justify-center text-primary-600 dark:text-primary-400 font-bold hover:bg-primary-200 dark:hover:bg-primary-800 transition">
                            {{ substr($conversation->otherUser()->name, 0, 1) }}
                        </a>
                        <div>
                            <a href="{{ route('users.show', $conversation->otherUser()) }}" class="font-bold text-slate-900 dark:text-slate-100 hover:text-primary-600 dark:hover:text-primary-400 transition">{{ $conversation->otherUser()->name }}</a>
                            <a href="{{ route('tickets.show', $conversation->ticket) }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline block">{{ $conversation->ticket->title }}</a>
                            @if($conversation->otherUser()->phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $conversation->otherUser()->phone) }}" class="text-xs text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 mt-0.5 inline-block">📞 Arayabilirsin</a>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                        <a href="{{ route('users.show', $conversation->otherUser()) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary-50 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 text-xs font-semibold rounded-lg hover:bg-primary-100 dark:hover:bg-primary-800 transition">Profil</a>
                        <a href="{{ route('tickets.show', $conversation->ticket) }}" class="text-xs text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200">İlanı Gör</a>
                        @if($alreadyReportedUser ?? false)
                            <span class="text-xs text-slate-400 dark:text-slate-500">Şikayetiniz alındı</span>
                        @else
                            <button type="button" @click="$refs.userReportModal.showModal()" class="text-xs text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 font-medium">Kullanıcıyı şikayet et</button>
                            <dialog x-ref="userReportModal" class="rounded-2xl shadow-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800 p-0 max-w-md w-full backdrop:bg-black/30">
                                <form action="{{ route('users.report', $conversation->otherUser()) }}" method="POST" class="p-6">
                                    @csrf
                                    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-2">Kullanıcıyı Şikayet Et</h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">{{ $conversation->otherUser()->name }} hakkında şikayet nedeninizi yazın. İnceleme yapılacaktır.</p>
                                    <textarea name="reason" rows="3" class="w-full rounded-xl border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 focus:border-primary-500 focus:ring-primary-500 py-2 px-4 text-sm mb-4" placeholder="Örn: Hakaret, dolandırıcılık iddiası, istenmeyen mesaj..."></textarea>
                                    <div class="flex gap-2">
                                        <button type="button" @click="$refs.userReportModal.close()" class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 font-medium hover:bg-slate-50 dark:hover:bg-slate-700">İptal</button>
                                        <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold">Gönder</button>
                                    </div>
                                </form>
                            </dialog>
                        @endif
                    </div>
                </div>

                <div class="p-4 space-y-4 max-h-[420px] overflow-y-auto bg-white dark:bg-slate-800" id="messages" x-ref="messagesContainer">
                    @foreach($conversation->messages->sortBy('created_at') as $msg)
                        @php $isMine = $msg->user_id === auth()->id(); @endphp
                        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $msg->id }}">
                            <div class="max-w-[80%] rounded-2xl px-4 py-2 {{ $isMine ? 'bg-primary-600 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200' }}">
                                <p class="text-sm">{{ $msg->body }}</p>
                                <p class="text-xs mt-1 flex items-center gap-1.5 {{ $isMine ? 'text-primary-200' : 'text-slate-400 dark:text-slate-500' }}">
                                    <span>{{ $msg->created_at->format('d.m.Y H:i') }}</span>
                                    <span class="msg-read-status inline-flex items-center gap-1" data-message-id="{{ $msg->id }}">
                                    @if($isMine)
                                        @if($msg->read_at)
                                            <span class="inline-flex -ml-0.5" title="Okundu">
                                                <svg class="w-4 h-4 text-primary-200" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                                <svg class="w-4 h-4 -ml-2.5 text-primary-200" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                            </span>
                                            <span class="font-medium">Okundu</span>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Gönderildi"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span class="font-medium">Gönderildi</span>
                                        @endif
                                    @else
                                        @if($msg->read_at)
                                            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20" title="Okundu"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                            <span class="font-medium">Okundu</span>
                                        @else
                                            <span class="opacity-80">Okunmadı</span>
                                        @endif
                                    @endif
                                    </span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                    <div x-show="otherUserTyping" class="flex justify-start items-center gap-2 py-1 text-slate-500 dark:text-slate-400 text-sm italic" x-cloak>
                        <span class="flex gap-1">
                            <span class="w-2 h-2 rounded-full bg-slate-400 dark:bg-slate-500 animate-bounce" style="animation-delay: 0ms"></span>
                            <span class="w-2 h-2 rounded-full bg-slate-400 dark:bg-slate-500 animate-bounce" style="animation-delay: 150ms"></span>
                            <span class="w-2 h-2 rounded-full bg-slate-400 dark:bg-slate-500 animate-bounce" style="animation-delay: 300ms"></span>
                        </span>
                        <span x-text="(otherUserName || 'Karşı taraf') + ' yazıyor...'"></span>
                    </div>
                </div>

                <form @submit.prevent="sendMessage()" class="p-4 border-t border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800">
                    @csrf
                    <div class="flex gap-2">
                        <input type="text" x-model="inputBody" @input.debounce.200ms="notifyTyping()" maxlength="2000" placeholder="Mesajınızı yazın..." class="flex-1 rounded-xl border-slate-200 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 dark:placeholder-slate-400 focus:border-primary-500 focus:ring-primary-500 py-3 px-4" :disabled="sending">
                        <button type="submit" class="px-5 py-3 bg-slate-900 hover:bg-primary-600 text-white font-semibold rounded-xl transition disabled:opacity-50" :disabled="sending">
                            <span x-show="!sending">Gönder</span>
                            <span x-show="sending">Gönderiliyor...</span>
                        </button>
                    </div>
                    <p class="text-red-500 text-xs mt-1" x-show="error" x-text="error"></p>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('messageRoom', (conversationId, currentUserId, lastMessageId, otherUserName) => ({
                conversationId,
                currentUserId,
                lastMessageId,
                otherUserName: otherUserName || 'Karşı taraf',
                otherUserTyping: false,
                inputBody: '',
                sending: false,
                error: '',
                pollInterval: null,
                typingTimeout: null,

                init() {
                    const tick = () => {
                        if (document.visibilityState === 'visible') this.fetchNewMessages();
                    };
                    this.pollInterval = setInterval(tick, 3000);
                },

                sendMessage() {
                    const body = this.inputBody.trim();
                    if (!body) return;
                    this.sending = true;
                    this.error = '';
                    const formData = new FormData();
                    formData.append('body', body);
                    formData.append('_token', document.querySelector('input[name="_token"]').value);
                    fetch(`/messages/conversation/${this.conversationId}`, {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success && data.message) {
                            this.appendMessage(data.message);
                            this.inputBody = '';
                            this.lastMessageId = data.message.id;
                        } else if (data.errors && data.errors.body) {
                            this.error = data.errors.body[0];
                        }
                    })
                    .catch(() => { this.error = 'Gönderilemedi.'; })
                    .finally(() => { this.sending = false; });
                },

                appendMessage(msg) {
                    const isMine = msg.user_id === this.currentUserId;
                    let readStatus = '';
                    if (isMine) {
                        readStatus = msg.read_at
                            ? '<span class="msg-read-status inline-flex items-center gap-1" data-message-id="' + msg.id + '"><span class="inline-flex -ml-0.5" title="Okundu"><svg class="w-4 h-4 text-primary-200" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg><svg class="w-4 h-4 -ml-2.5 text-primary-200" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg></span><span class="font-medium">Okundu</span></span>'
                            : '<span class="msg-read-status inline-flex items-center gap-1" data-message-id="' + msg.id + '"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" title="Gönderildi"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span class="font-medium">Gönderildi</span></span>';
                    } else {
                        readStatus = '<span class="msg-read-status inline-flex items-center gap-1" data-message-id="' + msg.id + '">' +
                            (msg.read_at
                                ? '<svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20" title="Okundu"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg><span class="font-medium">Okundu</span>'
                                : '<span class="opacity-80">Okunmadı</span>') + '</span>';
                    }
                    const div = document.createElement('div');
                    div.className = 'flex ' + (isMine ? 'justify-end' : 'justify-start');
                    div.dataset.messageId = msg.id;
                    div.innerHTML = '<div class="max-w-[80%] rounded-2xl px-4 py-2 ' + (isMine ? 'bg-primary-600 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200') + '">' +
                        '<p class="text-sm">' + escapeHtml(msg.body) + '</p>' +
                        '<p class="text-xs mt-1 flex items-center gap-1.5 ' + (isMine ? 'text-primary-200' : 'text-slate-400 dark:text-slate-500') + '">' +
                        '<span>' + escapeHtml(msg.created_at) + '</span>' + readStatus + '</p></div>';
                    this.$refs.messagesContainer.appendChild(div);
                    this.$refs.messagesContainer.scrollTop = this.$refs.messagesContainer.scrollHeight;
                },

                updateReadStatus(readMessageIds) {
                    if (!readMessageIds || !readMessageIds.length) return;
                    const okunduHtml = '<span class="inline-flex -ml-0.5" title="Okundu"><svg class="w-4 h-4 text-primary-200" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg><svg class="w-4 h-4 -ml-2.5 text-primary-200" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg></span><span class="font-medium">Okundu</span>';
                    readMessageIds.forEach(id => {
                        const el = this.$refs.messagesContainer.querySelector('.msg-read-status[data-message-id="' + id + '"]');
                        if (el && el.textContent.indexOf('Okundu') === -1) el.innerHTML = okunduHtml;
                    });
                },

                notifyTyping() {
                    if (this.typingTimeout) clearTimeout(this.typingTimeout);
                    this.typingTimeout = setTimeout(() => {
                        const formData = new FormData();
                        formData.append('_token', document.querySelector('input[name="_token"]').value);
                        fetch(`/messages/conversation/${this.conversationId}/typing`, {
                            method: 'POST',
                            body: formData,
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        });
                    }, 200);
                },

                fetchNewMessages() {
                    fetch(`/messages/conversation/${this.conversationId}/updates?after=${this.lastMessageId}`, {
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        this.otherUserTyping = !!data.typing;
                        if (data.typing_user_name) this.otherUserName = data.typing_user_name;
                        if (data.read_message_ids && data.read_message_ids.length) {
                            this.updateReadStatus(data.read_message_ids);
                        }
                        if (data.messages && data.messages.length) {
                            data.messages.forEach(msg => {
                                this.appendMessage(msg);
                                this.lastMessageId = Math.max(this.lastMessageId, msg.id);
                            });
                        }
                    });
                }
            }));
        });
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</x-app-layout>
