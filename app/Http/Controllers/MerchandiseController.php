<?php

namespace App\Http\Controllers;

use App\Models\DeliveryZone;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class MerchandiseController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('public/Merchandise', [
            'products' => Product::query()->orderBy('sort_order')->get(),
            'categories' => Product::query()
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
        ]);
    }

    public function show(Product $product): Response
    {
        return Inertia::render('public/ProductShow', [
            'product' => $product,
            'related' => Product::query()
                ->whereKeyNot($product->getKey())
                ->where('category', $product->category)
                ->limit(3)
                ->get(),
            'deliveryZones' => DeliveryZone::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'fee', 'is_nairobi']),
        ]);
    }
}
