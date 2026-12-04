<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserPageController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:admin,seller,buyer'],
            'active' => ['nullable', 'in:1,0'],
        ]);

        $users = User::with('sellerProfile')
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(function ($search) use ($term) {
                    $search->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when($filters['role'] ?? null, fn ($query, $role) =>
                $query->where('role', $role)
            )
            ->when(array_key_exists('active', $filters), fn ($query) =>
                $query->where('is_active', $filters['active'] === '1')
            )
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'sellers' => User::where('role', 'seller')->count(),
            'buyers' => User::where('role', 'buyer')->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'filters'));
    }

    public function show(Request $request, int $id): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $user = User::with('sellerProfile')->findOrFail($id);

        $details = [
            'transactions_as_buyer' => $user->transactions()->count(),
            'transactions_as_seller' => $user->sellerProfile?->transactions()->count() ?? 0,
            'reports_received' => Report::where('reported_user_id', $user->id)->count(),
        ];

        return view('admin.users.show', compact('user', 'details'));
    }

    public function deactivate(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $user = User::with('sellerProfile')->findOrFail($id);

        if ($user->isAdmin()) {
            throw ValidationException::withMessages([
                'user' => 'Akun Admin tidak dapat dinonaktifkan melalui fitur ini.',
            ]);
        }

        if ($user->id === $request->user()->id) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat menonaktifkan akun sendiri.',
            ]);
        }

        DB::transaction(function () use ($request, $user) {
            $user->update(['is_active' => false]);

            $user->sellerProfile?->update([
                'is_store_active' => false,
            ]);

            ActivityLogger::log(
                $request->user(),
                'user.deactivated',
                $user,
                "Admin menonaktifkan akun #{$user->id} ({$user->email})."
            );
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dinonaktifkan.');
    }

    public function activate(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $user = User::with('sellerProfile')->findOrFail($id);

        $user->update(['is_active' => true]);
        ActivityLogger::log(
            $request->user(),
            'user.activated',
            $user,
            "Admin mengaktifkan akun #{$user->id} ({$user->email})."
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil diaktifkan kembali.');
    }
}