<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('quantity', 'asc')->get();
        return view("admin.stock.index", compact("products"));
    }

    public function adjust(Product $product)
    {
        $movements = $product->stockMovements()->latest()->get();
        return view("admin.stock.adjust", compact("product", "movements"));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
        ]);

        $type = $request->input('type');
        $quantity = $request->input('quantity');

        if ($type === 'out' && $product->quantity < $quantity) {
            return back()->withErrors(['quantity' => 'La quantité en stock est insuffisante.']);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($product, $type, $quantity, $request) {
            $product->stockMovements()->create([
                'type' => $type,
                'quantity' => $quantity,
                'note' => $request->input('note'),
            ]);

            if ($type === 'in') {
                $product->increment('quantity', $quantity);
            } else {
                $product->decrement('quantity', $quantity);
            }
        });

        return redirect()->route('admin.stock.index')->with('success', 'Mouvement de stock enregistré avec succès.');
    }
}
