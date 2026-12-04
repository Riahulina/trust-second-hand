
@extends('layouts.seller')

@section('title', 'Percakapan Pembeli')

@section('content')
<div
    class="mx-auto max-w-5xl"
    id="seller-encrypted-chat"
    data-user-id="{{ auth()->id() }}"
    data-chat-id="{{ $chat->id }}"
    data-registration-url="{{ route('seller.encryption-key.store') }}"
    data-peer-key-url="{{ route('seller.chats.encryption-key', $chat) }}"
>
    <a href="{{ route('seller.chats.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-[#be405b] hover:underline">
        ← Kembali ke pesan
    </a>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-slate-50 px-5 py-4">
            <h1 class="font-bold text-slate-800">
                {{ $chat->buyer->name ?? 'Pembeli' }}
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Produk: {{ $chat->product->name ?? 'Produk' }}
            </p>
        </div>

        <div
            id="seller-encryption-status"
            class="border-b border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-600"
            role="status"
            aria-live="polite"
        >
            Menyiapkan enkripsi chat...
        </div>

        <div class="space-y-4 bg-slate-50/60 p-4 sm:p-6" id="seller-chat-messages">
            @forelse($chat->messages as $message)
                <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] rounded-2xl px-4 py-3 shadow-sm {{ $message->sender_id === auth()->id() ? 'rounded-br-md bg-[#be405b] text-white' : 'rounded-bl-md border border-slate-200 bg-white text-slate-800' }}">
                        @if($message->encryption_version === 1 && $message->encryption_iv)
                            <p
                                class="encrypted-chat-message whitespace-pre-wrap break-words text-sm"
                                data-ciphertext="{{ $message->message }}"
                                data-iv="{{ $message->encryption_iv }}"
                                data-version="{{ $message->encryption_version }}"
                            >Mendekripsi pesan...</p>
                        @else
                            <p class="whitespace-pre-wrap break-words text-sm italic opacity-80">
                                Pesan lama (belum terenkripsi).
                            </p>
                        @endif

                        <p class="mt-2 text-right text-[10px] {{ $message->sender_id === auth()->id() ? 'text-pink-100' : 'text-slate-400' }}">
                            {{ $message->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-sm text-slate-500">
                    Belum ada pesan dari pembeli. Kamu bisa mengirim pesan pertama.
                </div>
            @endforelse
        </div>

        <form
            id="seller-encrypted-chat-form"
            method="POST"
            action="{{ route('seller.chats.send', $chat) }}"
            class="flex gap-2 border-t border-slate-100 bg-white p-4"
        >
            @csrf

            <input type="hidden" name="message" id="seller-encrypted-message">
            <input type="hidden" name="encryption_iv" id="seller-encryption-iv">
            <input type="hidden" name="encryption_version" value="1">

            <textarea
                id="seller-plain-message"
                rows="2"
                maxlength="3000"
                required
                placeholder="Balas pesan pembeli..."
                class="min-w-0 flex-1 resize-y rounded-xl border-slate-200 text-sm focus:border-[#be405b] focus:ring-[#be405b]"
            ></textarea>

            <button
                id="seller-send-button"
                type="submit"
                disabled
                class="self-end rounded-xl bg-[#be405b] px-5 py-3 text-sm font-semibold text-white opacity-50 hover:bg-[#a93650] disabled:cursor-not-allowed"
            >
                Kirim
            </button>
        </form>

        <p
            id="seller-encryption-error"
            class="hidden px-4 pb-3 text-sm text-red-600"
            role="alert"
        ></p>

        @error('message')
            <p class="px-4 pb-3 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const container = document.getElementById('seller-encrypted-chat');

    if (!container) return;

    const statusElement = document.getElementById('seller-encryption-status');
    const errorElement = document.getElementById('seller-encryption-error');
    const form = document.getElementById('seller-encrypted-chat-form');
    const textarea = document.getElementById('seller-plain-message');
    const sendButton = document.getElementById('seller-send-button');

    const encryptedInput = document.getElementById('seller-encrypted-message');
    const ivInput = document.getElementById('seller-encryption-iv');

    let encryption = null;
    let submitting = false;

    function showError(message) {
        errorElement.textContent = message;
        errorElement.classList.remove('hidden');
    }

    try {
        if (!window.TrustChatEncryption) {
            throw new Error('Modul enkripsi belum dimuat. Muat ulang halaman.');
        }

        encryption = await window.TrustChatEncryption.initializeChatEncryption({
            userId: container.dataset.userId,
            chatId: container.dataset.chatId,
            registrationUrl: container.dataset.registrationUrl,
            peerKeyUrl: container.dataset.peerKeyUrl,
        });

        const encryptedMessages = container.querySelectorAll(
            '.encrypted-chat-message'
        );

        for (const element of encryptedMessages) {
            try {
                if (element.dataset.version !== '1') {
                    throw new Error('Versi enkripsi tidak didukung.');
                }

                const plaintext = await encryption.decryptMessage(
                    element.dataset.ciphertext,
                    element.dataset.iv
                );

                element.textContent = plaintext;

            } catch (error) {
                element.textContent = 'Pesan tidak dapat didekripsi.';
                console.error('Dekripsi pesan gagal:', error);
            }
        }

        statusElement.textContent = 'Chat terenkripsi aktif.';
        statusElement.classList.add('text-green-700');

        sendButton.disabled = false;
        sendButton.classList.remove('opacity-50');

    } catch (error) {
        statusElement.textContent = 'Enkripsi chat belum siap.';

        showError(
            error.message || 'Gagal menyiapkan enkripsi chat.'
        );

        console.error('Inisialisasi enkripsi gagal:', error);
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (!encryption || submitting) return;

        const plaintext = textarea.value;

        if (!plaintext.trim()) {
            showError('Pesan tidak boleh kosong.');
            return;
        }

        submitting = true;
        sendButton.disabled = true;
        sendButton.textContent = 'Mengirim...';

        errorElement.classList.add('hidden');

        try {
            const encrypted = await encryption.encryptMessage(plaintext);

            encryptedInput.value = encrypted.message;
            ivInput.value = encrypted.encryption_iv;

            // Hapus teks asli sebelum dikirim ke server.
            textarea.value = '';

            // Form hanya mengirim ciphertext, IV, dan versi enkripsi.
            form.submit();

        } catch (error) {
            textarea.value = plaintext;

            showError(
                error.message || 'Pesan gagal dienkripsi.'
            );

            submitting = false;
            sendButton.disabled = false;
            sendButton.textContent = 'Kirim';
        }
    });
});
</script>
@endpush