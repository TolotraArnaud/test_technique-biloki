<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts   = \App\Models\Product::count();
        $totalClients    = \App\Models\Client::count();
        $alertProducts   = \App\Models\Product::whereColumn('quantity', '<=', 'seuil_alert')->count();
        $stockValue      = \App\Models\Product::selectRaw('SUM(price * quantity) as total')->value('total') ?? 0;

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalClients',
            'alertProducts',
            'stockValue',
        ));
    }
}
