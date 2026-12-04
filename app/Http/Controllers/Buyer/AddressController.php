<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->latest('id')->get();

        return response()->json(['addresses' => $addresses]);
    }

    public function store(AddressRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $address = DB::transaction(function () use ($user, $data) {
            // alamat pertama otomatis menjadi alamat utama
            $isDefault = ! $user->addresses()->exists() || ! empty($data['is_default']);

            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            return $user->addresses()->create($data + ['is_default' => $isDefault]);
        });

        return response()->json(['message' => 'Alamat ditambahkan.', 'address' => $address], 201);
    }

    public function update(AddressRequest $request, int $id): JsonResponse
    {
        $user = $request->user();
        $address = $user->addresses()->findOrFail($id);
        $data = $request->validated();

        DB::transaction(function () use ($user, $address, $data) {
            // alamat utama tidak boleh di-unset langsung; pilih alamat lain sebagai utama
            if ($address->is_default && array_key_exists('is_default', $data) && ! $data['is_default']) {
                $data['is_default'] = true;
            }

            if (! empty($data['is_default'])) {
                $user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }

            $address->update($data);
        });

        return response()->json(['message' => 'Alamat diperbarui.', 'address' => $address->fresh()]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $address = $user->addresses()->findOrFail($id);

        DB::transaction(function () use ($user, $address) {
            $wasDefault = $address->is_default;
            $address->delete();   // aman: transaksi lama menyimpan salinan alamat

            if ($wasDefault) {
                $user->addresses()->latest('id')->first()?->update(['is_default' => true]);
            }
        });

        return response()->json(['message' => 'Alamat dihapus.']);
    }

    public function setDefault(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $address = $user->addresses()->findOrFail($id);

        DB::transaction(function () use ($user, $address) {
            $user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return response()->json(['message' => 'Alamat utama diperbarui.', 'address' => $address->fresh()]);
    }
}
