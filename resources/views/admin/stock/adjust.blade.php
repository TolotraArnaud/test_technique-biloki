@extends('layouts.admin')

@section('title', 'Ajuster le stock')
@section('subtitle', $product->name)

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Section Ajustement --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">
                <p class="text-sm font-medium text-slate-400 uppercase tracking-widest">Stock Actuel</p>
                <p class="text-6xl font-black text-[#0f1e3c] mt-2">{{ $product->quantity }}</p>
            </div>

            <form action="{{ route('admin.stock.store', $product) }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 space-y-6">
                @csrf
                
                <div class="space-y-3">
                    <label class="text-sm font-bold text-slate-700 block">Type de mouvement</label>
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer group">
                            <input type="radio" name="type" value="in" class="sr-only peer" checked>
                            <div class="py-3 text-center rounded-xl border-2 border-slate-100 peer-checked:border-green-500 peer-checked:bg-green-50 transition-all">
                                <span class="text-sm font-bold text-slate-400 peer-checked:text-green-600">ENTREE</span>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer group">
                            <input type="radio" name="type" value="out" class="sr-only peer">
                            <div class="py-3 text-center rounded-xl border-2 border-slate-100 peer-checked:border-red-500 peer-checked:bg-red-50 transition-all">
                                <span class="text-sm font-bold text-slate-400 peer-checked:text-red-600">SORTIE</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Quantité</label>
                    <input type="number" name="quantity" min="1" value="1" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0 @error('quantity') border-red-500 @enderror" required>
                    @error('quantity') <p class="text-xs text-red-500 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Note (facultatif)</label>
                    <textarea name="note" rows="3" class="w-full rounded-xl border-slate-200 focus:border-orange-500 focus:ring-0" placeholder="Raison de l'ajustement..."></textarea>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-orange-500/30 transition-all">
                    Valider l'ajustement
                </button>
            </form>
        </div>

        {{-- Section Historique --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-[#0f1e3c]">Historique des mouvements</h3>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4 text-center">Quantité</th>
                            <th class="px-6 py-4">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($movements as $movement)
                        <tr class="text-sm hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                {{ $movement->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($movement->type === 'in')
                                    <span class="px-2 py-0.5 rounded-lg bg-green-50 text-green-600 text-[10px] font-black border border-green-200 uppercase">Entrée</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-lg bg-red-50 text-red-600 text-[10px] font-black border border-red-200 uppercase">Sortie</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center font-bold {{ $movement->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                            </td>
                            <td class="px-6 py-4 text-slate-500 max-w-xs truncate">
                                {{ $movement->note ?: '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400 italic">Aucun mouvement pour le moment.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
