<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SellerShipmentsPageController extends Controller
{
    private function sellerProfile()
    {
        abort_unless(auth()->user()->role === 'seller', 403);

        return auth()->user()->sellerProfile
            ?? abort(404, 'Profil toko tidak ditemukan.');
    }

    public function index(Request $request)
    {
        $profile = $this->sellerProfile();

        $validStatuses = [
            'pending',
            'shipped',
            'in_transit',
            'delivered',
        ];

        $shipments = $profile->transactions()
            ->with(['buyer', 'shipment'])
            ->whereHas('shipment')
            ->when(
                in_array($request->status, $validStatuses),
                fn ($query) => $query->whereHas('shipment', function ($shipment) use ($request) {
                    $shipment->where('status', $request->status);
                })
            )
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('shipment', function ($shipment) use ($search) {
                            $shipment->where('tracking_number', 'like', "%{$search}%")
                                ->orWhere('courier', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'all' => $profile->transactions()->whereHas('shipment')->count(),

            'pending' => $profile->transactions()
                ->whereHas('shipment', fn ($q) => $q->where('status', 'pending'))
                ->count(),

            'shipped' => $profile->transactions()
                ->whereHas('shipment', fn ($q) => $q->where('status', 'shipped'))
                ->count(),

            'in_transit' => $profile->transactions()
                ->whereHas('shipment', fn ($q) => $q->where('status', 'in_transit'))
                ->count(),

            'delivered' => $profile->transactions()
                ->whereHas('shipment', fn ($q) => $q->where('status', 'delivered'))
                ->count(),
        ];

        return view('seller.shipments.daftar-pengiriman', compact(
            'shipments',
            'statistics'
        ));
    }
}