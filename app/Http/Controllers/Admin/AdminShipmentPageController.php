<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminShipmentPageController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,shipped,in_transit,delivered'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Shipment::query()
            ->with([
                'transaction.buyer',
                'transaction.sellerProfile.user',
            ]);

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];

            $query->where(function ($search) use ($keyword) {
                $search->where('tracking_number', 'like', "%{$keyword}%")
                    ->orWhere('courier', 'like', "%{$keyword}%")
                    ->orWhere('service', 'like', "%{$keyword}%")
                    ->orWhereHas('transaction', function ($transaction) use ($keyword) {
                        $transaction->where('invoice_number', 'like', "%{$keyword}%")
                            ->orWhereHas('buyer', function ($buyer) use ($keyword) {
                                $buyer->where('name', 'like', "%{$keyword}%")
                                    ->orWhere('email', 'like', "%{$keyword}%");
                            })
                            ->orWhereHas('sellerProfile', function ($seller) use ($keyword) {
                                $seller->where('store_name', 'like', "%{$keyword}%");
                            });
                    });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $shipments = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'total' => Shipment::count(),
            'pending' => Shipment::where('status', 'pending')->count(),
            'shipped' => Shipment::where('status', 'shipped')->count(),
            'in_transit' => Shipment::where('status', 'in_transit')->count(),
            'delivered' => Shipment::where('status', 'delivered')->count(),
        ];

        return view('admin.shipments.daftar-pengiriman', compact(
            'shipments',
            'statistics'
        ));
    }
}
