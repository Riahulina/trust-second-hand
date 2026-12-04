<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class BuyerProductPageController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->status === 'active', 404);

        $product->load([
            'category',
            'images',
            'primaryImage',
            'sellerProfile.user',
        ]);

        return view('buyer.products.detail-produk', compact('product'));
    }
}