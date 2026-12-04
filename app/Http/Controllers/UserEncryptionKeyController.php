<?php

namespace App\Http\Controllers;

use App\Models\ProductChat;
use App\Models\UserEncryptionKey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserEncryptionKeyController extends Controller
{
    /**
     * Mendaftarkan kunci publik milik pengguna yang sedang login.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_unless(
            $user->isBuyer() || $user->isSeller(),
            403
        );

        $validated = $request->validate([
            'public_key' => ['required', 'array'],
            'public_key.kty' => ['required', 'string', 'in:EC'],
            'public_key.crv' => ['required', 'string', 'in:P-256'],
            'public_key.x' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{43}$/'],
            'public_key.y' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{43}$/'],
        ]);

        $publicKey = $validated['public_key'];

        // Kunci privat tidak boleh dikirim ke server.
        abort_if(array_key_exists('d', $publicKey), 422, 'Kunci privat tidak boleh dikirim.');

        $existingKey = UserEncryptionKey::where('user_id', $user->id)
            ->first();

        if ($existingKey) {
            $oldKey = json_decode($existingKey->public_key, true);

            if (
                !is_array($oldKey) ||
                ($oldKey['kty'] ?? null) !== $publicKey['kty'] ||
                ($oldKey['crv'] ?? null) !== $publicKey['crv'] ||
                ($oldKey['x'] ?? null) !== $publicKey['x'] ||
                ($oldKey['y'] ?? null) !== $publicKey['y']
            ) {
                return response()->json([
                    'message' => 'Kunci publik sudah terdaftar. Penggantian kunci memerlukan proses rotasi atau pemulihan.',
                ], 409);
            }

            return response()->json([
                'message' => 'Kunci publik sudah terdaftar.',
                'key_version' => $existingKey->key_version,
            ]);
        }

        $encryptionKey = UserEncryptionKey::create([
            'user_id' => $user->id,
            'public_key' => json_encode($publicKey),
            'algorithm' => 'ECDH-P256',
            'key_version' => 1,
        ]);

        return response()->json([
            'message' => 'Kunci publik berhasil didaftarkan.',
            'key_version' => $encryptionKey->key_version,
        ], 201);
    }

    /**
     * Mengambil kunci publik lawan bicara dalam sebuah chat.
     */
    public function show(Request $request, ProductChat $chat): JsonResponse
    {
        $user = $request->user();

        if ($user->isBuyer()) {
            abort_unless($chat->buyer_id === $user->id, 403);

            $chat->loadMissing('sellerProfile');

            $otherUserId = $chat->sellerProfile?->user_id;
        } elseif ($user->isSeller()) {
            $sellerProfile = $user->sellerProfile;

            abort_unless(
                $sellerProfile &&
                $chat->seller_profile_id === $sellerProfile->id,
                403
            );

            $otherUserId = $chat->buyer_id;
        } else {
            abort(403);
        }

        abort_unless($otherUserId, 404);

        $encryptionKey = UserEncryptionKey::where('user_id', $otherUserId)
            ->first();

        if (!$encryptionKey) {
            return response()->json([
                'message' => 'Lawan bicara belum mengaktifkan enkripsi chat.',
            ], 404);
        }

        return response()->json([
            'public_key' => json_decode($encryptionKey->public_key, true),
            'algorithm' => $encryptionKey->algorithm,
            'key_version' => $encryptionKey->key_version,
        ]);
    }
}
