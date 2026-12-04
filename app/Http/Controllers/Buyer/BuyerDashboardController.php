<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BuyerDashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $byStatus = $user->transactions()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        $spent = (float) $user->transactions()
            ->whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed', 'refund_requested'])
            ->sum('total_amount');

        return response()->json([
            'transactions_by_status' => $byStatus,
            'awaiting_payment' => (int) ($byStatus['pending_payment'] ?? 0),
            'total_spent' => $spent,
            'cart_items' => CartItem::whereHas('cart', fn ($q) => $q->where('user_id', $user->id))->count(),
            'open_refunds' => $user->refunds()->whereIn('status', ['requested', 'seller_responded', 'under_review', 'approved'])->count(),
            'unread_notifications' => $user->unreadNotifications()->count(),
        ]);
    }
}
