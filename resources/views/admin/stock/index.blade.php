@extends('layouts.admin')

@section('title', 'Gestion du Stock')
@section('subtitle', 'Aperçu de l\'inventaire et ajustements')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xs font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Produit</th>
                    <th class="px-6 py-4">SKU</th>
                    <th class="px-6 py-4 text-center">Stock Actuel</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($products as $product)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-medium text-[#0f1e3c]">{{ $product->name }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $product->sku }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($product->quantity == 0)
                            <span class="px-3 py-1 rounded-full bg-red-50 text-red-600 text-xs font-bold ring-1 ring-inset ring-red-600/20">
                                Rupture
                            </span>
                        @elseif($product->quantity <= $product->seuil_alert)
                            <span class="px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-xs font-bold ring-1 ring-inset ring-orange-600/20">
                                {{ $product->quantity }} (Faible)
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-600 text-xs font-bold ring-1 ring-inset ring-green-600/20">
                                {{ $product->quantity }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.stock.adjust', $product) }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 text-[#0f1e3c] px-4 py-1.5 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                            Ajuster
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
