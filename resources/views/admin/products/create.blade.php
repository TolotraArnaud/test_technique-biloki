@extends('layouts.admin')

@section('title', 'Nouveau produit')
@section('subtitle', 'Ajouter une référence au catalogue')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Nom du produit</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('name') border-red-500 @enderror" required>
                @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">SKU (Référence)</label>
                <input type="text" name="sku" value="{{ old('sku') }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('sku') border-red-500 @enderror" required>
                @error('sku') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Catégorie</label>
                <select name="category_id" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('category_id') border-red-500 @enderror" required>
                    <option value="">Sélectionner</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Prix (€)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('price') border-red-500 @enderror" required>
                @error('price') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Quantité en stock</label>
                <input type="number" name="quantity" value="{{ old('quantity', 0) }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('quantity') border-red-500 @enderror" required>
                @error('quantity') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Seuil d'alerte</label>
                <input type="number" name="seuil_alert" value="{{ old('seuil_alert', 5) }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('seuil_alert') border-red-500 @enderror" required>
                @error('seuil_alert') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">Description</label>
            <textarea name="description" rows="4" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
            @error('description') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded-xl text-slate-500 font-medium hover:bg-slate-50 transition-colors">
                Annuler
            </a>
            <button type="submit" class="bg-[#0f1e3c] text-white px-8 py-2 rounded-xl font-medium shadow-lg hover:bg-[#1a2b4b] transition-all">
                Enregistrer le produit
            </button>
        </div>
    </form>
</div>
@endsection
