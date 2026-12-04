<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductChat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\UserEncryptionKey;

class ProductChatController extends Controller
{
    public function buyerIndex(Request $request): View
    {
        abort_unless($request->user()->isBuyer(), 403);

        $chats = ProductChat::with([
            'product.primaryImage',
            'sellerProfile.user',
            'messages' => fn ($query) => $query->latest()->limit(1),
        ])
            ->where('buyer_id', $request->user()->id)
            ->withCount('messages')
            ->latest('updated_at')
            ->paginate(15);

        return view('buyer.chats.daftar-chat', compact('chats'));
    }

    public function sellerIndex(Request $request): View
    {
        abort_unless($request->user()->isSeller(), 403);

        $sellerProfile = $request->user()->sellerProfile;

        abort_unless($sellerProfile, 403);

        $chats = ProductChat::with([
            'product.primaryImage',
            'buyer',
            'messages' => fn ($query) => $query->latest()->limit(1),
        ])
            ->where('seller_profile_id', $sellerProfile->id)
            ->withCount('messages')
            ->latest('updated_at')
            ->paginate(15);

        return view('seller.chats.daftar-chat', compact('chats'));
    }

    public function start(Request $request, Product $product): RedirectResponse
    {
        abort_unless($request->user()->isBuyer(), 403);
        abort_unless($product->status === 'active', 404);

        $product->loadMissing('sellerProfile');

        $sellerProfile = $product->sellerProfile;

        abort_unless($sellerProfile, 404);
        abort_unless($sellerProfile->user_id !== $request->user()->id, 403);

        $chat = ProductChat::firstOrCreate([
            'product_id' => $product->id,
            'buyer_id' => $request->user()->id,
            'seller_profile_id' => $sellerProfile->id,
        ]);

        return redirect()->route('buyer.chats.show', $chat);
    }

    public function buyerShow(Request $request, ProductChat $chat): View
    {
        abort_unless($request->user()->isBuyer(), 403);
        abort_unless($chat->buyer_id === $request->user()->id, 403);

        $chat->load([
            'product.primaryImage',
            'sellerProfile.user',
            'messages.sender',
        ]);

        $chat->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('buyer.chats.detail-chat', compact('chat'));
    }

    public function sellerShow(Request $request, ProductChat $chat): View
    {
        abort_unless($request->user()->isSeller(), 403);

        $sellerProfile = $request->user()->sellerProfile;

        abort_unless(
            $sellerProfile && $chat->seller_profile_id === $sellerProfile->id,
            403
        );

        $chat->load([
            'product.primaryImage',
            'buyer',
            'messages.sender',
        ]);

        $chat->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('seller.chats.detail-chat', compact('chat'));
    }

    
public function send(Request $request, ProductChat $chat): RedirectResponse
{
    $user = $request->user();

    if ($user->isBuyer()) {
        abort_unless($chat->buyer_id === $user->id, 403);

        $chat->loadMissing('sellerProfile');

        $otherUserId = $chat->sellerProfile?->user_id;
        $redirectRoute = 'buyer.chats.show';
    } elseif ($user->isSeller()) {
        $sellerProfile = $user->sellerProfile;

        abort_unless(
            $sellerProfile && $chat->seller_profile_id === $sellerProfile->id,
            403
        );

        $otherUserId = $chat->buyer_id;
        $redirectRoute = 'seller.chats.show';
    } else {
        abort(403);
    }

    abort_unless($otherUserId, 404);

    $validated = $request->validate([
        'message' => [
            'required',
            'string',
            'min:24',
            'max:12000',
            'regex:/^[A-Za-z0-9+\/=]+$/',
        ],
        'encryption_iv' => [
            'required',
            'string',
            'size:16',
            'regex:/^[A-Za-z0-9+\/=]+$/',
        ],
        'encryption_version' => [
            'required',
            'integer',
            'in:1',
        ],
    ]);

    // Pastikan kedua pengguna sudah memiliki kunci publik.
    $keyCount = UserEncryptionKey::whereIn('user_id', [
        $user->id,
        $otherUserId,
    ])->count();

    abort_unless(
        $keyCount === 2,
        422,
        'Enkripsi chat belum siap. Pastikan kedua pengguna sudah mendaftarkan kunci enkripsi.'
    );

    // Pastikan ciphertext dan IV merupakan Base64 yang valid.
    $ciphertext = base64_decode($validated['message'], true);
    $iv = base64_decode($validated['encryption_iv'], true);

    abort_if(
        $ciphertext === false || strlen($ciphertext) < 16,
        422,
        'Data pesan terenkripsi tidak valid.'
    );

    abort_if(
        $iv === false || strlen($iv) !== 12,
        422,
        'Data IV enkripsi tidak valid.'
    );

    $chat->messages()->create([
        'sender_id' => $user->id,
        'message' => $validated['message'],
        'encryption_iv' => $validated['encryption_iv'],
        'encryption_version' => $validated['encryption_version'],
    ]);

    $chat->touch();

    return redirect()
        ->route($redirectRoute, $chat)
        ->with('success', 'Pesan berhasil dikirim.');
}
}