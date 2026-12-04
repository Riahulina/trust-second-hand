<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserManagementController extends Controller
{
    /** Filter: ?role=admin|seller|buyer&active=1|0&q=<nama/email> */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'role' => ['nullable', 'in:admin,seller,buyer'],
            'active' => ['nullable', 'boolean'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $users = User::with('sellerProfile')
            ->when($request->role, fn ($q, $r) => $q->where('role', $r))
            ->when($request->has('active'), fn ($q) => $q->where('is_active', $request->boolean('active')))
            ->when($request->q, function ($q, $term) {
                $like = '%' . addcslashes($term, '%_\\') . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->latest('id')
            ->paginate(15)
            ->through(fn (User $u) => $this->present($u));

        return response()->json($users);
    }

    public function show(int $id): JsonResponse
    {
        $user = User::with('sellerProfile')->findOrFail($id);

        return response()->json([
            'user' => $this->present($user) + [
                'transactions_as_buyer' => $user->transactions()->count(),
                'transactions_as_seller' => $user->sellerProfile?->transactions()->count() ?? 0,
                'reports_received' => Report::where('reported_user_id', $user->id)->count(),
            ],
        ]);
    }

    public function deactivate(Request $request, int $id): JsonResponse
    {
        $user = User::with('sellerProfile')->findOrFail($id);

        if ($user->isAdmin()) {
            throw ValidationException::withMessages(['user' => ['Akun admin tidak bisa dinonaktifkan lewat endpoint ini.']]);
        }

        DB::transaction(function () use ($request, $user) {
            $user->update(['is_active' => false]);
            $user->tokens()->delete();   // paksa logout di semua perangkat

            // toko ikut tidak tampil di etalase
            $user->sellerProfile?->update(['is_store_active' => false]);

            ActivityLogger::log($request->user(), 'user.deactivated', $user, "Admin menonaktifkan akun #{$user->id} ({$user->email}).");
        });

        return response()->json(['message' => 'Akun dinonaktifkan.', 'user' => $this->present($user->fresh('sellerProfile'))]);
    }

    public function activate(Request $request, int $id): JsonResponse
    {
        $user = User::with('sellerProfile')->findOrFail($id);

        $user->update(['is_active' => true]);
        ActivityLogger::log($request->user(), 'user.activated', $user, "Admin mengaktifkan akun #{$user->id} ({$user->email}).");

        return response()->json(['message' => 'Akun diaktifkan. Penjual perlu mengaktifkan toko lagi secara manual.', 'user' => $this->present($user)]);
    }

    private function present(User $u): array
    {
        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role' => $u->role,
            'is_active' => (bool) $u->is_active,
            'store_name' => $u->sellerProfile?->store_name,
            'created_at' => $u->created_at,
        ];
    }
}
