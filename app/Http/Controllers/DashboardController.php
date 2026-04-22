<?php

namespace App\Http\Controllers;

use App\Models\parfum;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $hasStock = Schema::hasColumn('parfums', 'stock');
        $columns = array_values(array_filter([
            'id',
            Schema::hasColumn('parfums', 'name') ? 'name' : null,
            Schema::hasColumn('parfums', 'brand') ? 'brand' : null,
            Schema::hasColumn('parfums', 'category') ? 'category' : null,
            Schema::hasColumn('parfums', 'price') ? 'price' : null,
            $hasStock ? 'stock' : null,
            Schema::hasColumn('parfums', 'image_path') ? 'image_path' : null,
            Schema::hasColumn('parfums', 'image_url') ? 'image_url' : null,
            Schema::hasColumn('parfums', 'link') ? 'link' : null,
            'created_at',
        ]));

        return view('dashboard', [
            'totalParfums' => parfum::count(),
            'totalStock' => $hasStock ? parfum::sum('stock') : 0,
            'latestParfums' => parfum::query()->select($columns)->latest()->take(5)->get(),
        ]);
    }
}
