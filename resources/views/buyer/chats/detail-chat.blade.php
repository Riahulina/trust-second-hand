@extends('layouts.buyer')

@section('title', 'Percakapan')

@section('buyer-content')
<div
    class="mx-auto max-w-5xl"
    id="buyer-encrypted-chat"
    data-user-id="{{ auth()->id() }}"
    data-chat-id="{{ $chat->id }}"
    data-registration-url="{{ route('buyer.encryption-key.store') }}"
    data-peer-key-url="{{ route('buyer.chats.encryption-key', $chat) }}"
>
    <a href="{{ route('buyer.chats.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-[#be405b] hover:underline">
        ← Kembali ke pesan
    </a>

    <div class="overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm">
        <div class="border-b border-gray-100 bg-pink-50/60 px-5 py-4">
            <h1 class="font-bold text-[#3f2630]">
                {{ $chat->sellerProfile->user->name ?? 'Penjual' }}
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Produk: {{ $chat->product->name ?? 'Produk' }}
            </p>
        </div>

        <div
            id="buyer-encryption-status"
            class="border-b border-pink-100 bg-pink-50 px-5 py-3 text-sm text-gray-600"
            role="status"
            aria-live="polite"
        >
            Menyiapkan enkripsi chat...
        </div>

        <div class="space-y-4 bg-[#fffafb] p-4 sm:p-6" id="buyer-chat-messages">
            @forelse($chat->messages as $message)
                <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] rounded-2xl px-4 py-3 shadow-sm {{ $message->sender_id === auth()->id() ? 'rounded-br-md bg-[#be405b] text-white' : 'rounded-bl-md border border-pink-100 bg-white text-[#3f2630]' }}">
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

                        <p class="mt-2 text-right text-[10px] {{ $message->sender_id === auth()->id() ? 'text-pink-100' : 'text-gray-400' }}">
                            {{ $message->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-sm text-gray-500">
                    Belum ada pesan. Mulai percakapan dengan penjual.
                </div>
            @endforelse
        </div>

        <form
            id="buyer-encrypted-chat-form"
            method="POST"
            action="{{ route('buyer.chats.send', $chat) }}"
            class="flex gap-2 border-t border-gray-100 bg-white p-4"
        >
            @csrf

            <input
                type="hidden"
                name="message"
                id="buyer-encrypted-message"
            >

            <input
                type="hidden"
                name="encryption_iv"
                id="buyer-encryption-iv"
            >

            <input
                type="hidden"
                name="encryption_version"
                value="1"
            >

            <textarea
                id="buyer-plain-message"
                rows="2"
                maxlength="3000"
                required
                placeholder="Tulis pesan..."
                class="min-w-0 flex-1 resize-y rounded-xl border-gray-200 text-sm focus:border-[#be405b] focus:ring-[#be405b]"
            ></textarea>

            <button
                id="buyer-send-button"
                type="submit"
                disabled
                class="self-end rounded-xl bg-[#be405b] px-5 py-3 text-sm font-semibold text-white opacity-50 hover:bg-[#a93650] disabled:cursor-not-allowed"
            >
                Kirim
            </button>
        </form>

        <p
            id="buyer-encryption-error"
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
    const container = document.getElementById('buyer-encrypted-chat');

    if (!container) return;

    const statusElement = document.getElementById('buyer-encryption-status');
    const errorElement = document.getElementById('buyer-encryption-error');
    const form = document.getElementById('buyer-encrypted-chat-form');
    const textarea = document.getElementById('buyer-plain-message');
    const sendButton = document.getElementById('buyer-send-button');

    const encryptedInput = document.getElementById('buyer-encrypted-message');
    const ivInput = document.getElementById('buyer-encryption-iv');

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