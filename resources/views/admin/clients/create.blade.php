@extends('layouts.admin')

@section('title', 'Nouveau client')
@section('subtitle', 'Ajout d\'un client à la base')

@section('content')
<div class="max-w-2xl mx-auto">
    <form action="{{ route('admin.clients.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Prénom</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('first_name') border-red-500 @enderror" required>
                @error('first_name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-semibold text-slate-700">Nom</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('last_name') border-red-500 @enderror" required>
                @error('last_name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('email') border-red-500 @enderror" required>
            @error('email') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">Téléphone</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('phone') border-red-500 @enderror" required>
            @error('phone') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700">Adresse</label>
            <textarea name="address" rows="3" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('address') border-red-500 @enderror" required>{{ old('address') }}</textarea>
            @error('address') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.clients.index') }}" class="px-6 py-2 rounded-xl text-slate-500 font-medium hover:bg-slate-50 transition-colors">
                Annuler
            </a>
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-2 rounded-xl font-bold shadow-lg shadow-orange-500/30 transition-all">
                Enregistrer le client
            </button>
        </div>
    </form>
</div>
@endsection
