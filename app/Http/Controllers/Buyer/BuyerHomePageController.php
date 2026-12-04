<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BuyerHomePageController extends Controller
{
    private function reservedStockSql(): string
    {
        return "(SELECT COALESCE(SUM(transaction_details.quantity), 0)
            FROM transaction_details
            INNER JOIN transactions
                ON transactions.id = transaction_details.transaction_id
            WHERE transaction_details.product_id = products.id
                AND transactions.status = ?
                AND transactions.expires_at > ?)";
    }

    private function reservedStockBindings(): array
    {
        return ['pending_payment', now()];
    }

    public function index(Request $request): View
    {
        $reservedSql = $this->reservedStockSql();
        $bindings = $this->reservedStockBindings();

        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->withCount([
                'products' => function ($query) use ($reservedSql, $bindings) {
                    $query->where('status', 'active')
                        ->whereRaw(
                            "products.stock - {$reservedSql} > 0",
                            $bindings
                        );
                }
            ])
            ->orderBy('name')
            ->get();

        $productQuery = Product::query()
            ->select('products.*')
            ->selectRaw(
                "GREATEST(products.stock - {$reservedSql}, 0) AS available_stock",
                $bindings
            )
            ->with(['category', 'primaryImage', 'sellerProfile'])
            ->where('status', 'active')
            ->whereRaw(
                "products.stock - {$reservedSql} > 0",
                $bindings
            );

        if ($request->filled('search')) {
            $search = trim($request->search);

            $productQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $productQuery->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category)
                    ->where('is_active', true);
            });
        }

        $products = $productQuery
            ->latest()
            ->take(8)
            ->get();

        $totalProducts = Product::query()
            ->where('status', 'active')
            ->whereRaw(
                "products.stock - {$reservedSql} > 0",
                $bindings
            )
            ->count();

        return view('buyer.beranda', compact(
            'categories',
            'products',
            'totalProducts'
        ));
    }
}
