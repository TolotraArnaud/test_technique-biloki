@extends('layouts.admin')

@section('title', 'Modifier le produit')
@section('subtitle', 'Mise à jour des informations du catalogue')

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">Nom du produit</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('name') border-red-500 @enderror"
                        required>
                    @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">SKU (Référence)</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('sku') border-red-500 @enderror"
                        required>
                    @error('sku') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">Catégorie</label>
                    <select name="category_id"
                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('category_id') border-red-500 @enderror"
                        required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">Prix (€)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('price') border-red-500 @enderror"
                        required>
                    @error('price') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">Quantité en stock</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}"
                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('quantity') border-red-500 @enderror"
                        required>
                    @error('quantity') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">Seuil d'alerte</label>
                    <input type="number" name="seuil_alert" value="{{ old('seuil_alert', $product->seuil_alert) }}"
                        class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('seuil_alert') border-red-500 @enderror"
                        required>
                    @error('seuil_alert') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Description</label>
                <textarea name="description" rows="4"
                    class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-between items-center pt-4">
                <button type="button"
                    onclick="confirm('Supprimer ce produit ?') && document.getElementById('delete-form').submit()"
                    class="text-red-500 text-sm font-medium hover:underline">
                    Supprimer le produit
                </button>
                <div class="flex gap-3">
                    <a href="{{ route('admin.products.index') }}"
                        class="px-6 py-2 rounded-xl text-slate-500 font-medium hover:bg-slate-50 transition-colors">
                        Annuler
                    </a>
                    <button type="submit"
                        class="bg-[#0f1e3c] text-white px-8 py-2 rounded-xl font-medium shadow-lg hover:bg-[#1a2b4b] transition-all">
                        Mettre à jour
                    </button>
                </div>
            </div>
        </form>

        <form id="delete-form" action="{{ route('admin.products.destroy', $product) }}" method="POST" class="hidden">
            @csrf @method('DELETE')
        </form>
    </div>
@endsection