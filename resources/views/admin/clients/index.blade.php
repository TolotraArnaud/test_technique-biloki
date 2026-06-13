@extends('layouts.admin')

@section('title', 'Clients')
@section('subtitle', 'Gestion de la base client')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <form action="{{ route('admin.clients.index') }}" method="GET" class="relative w-1/3">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-xl leading-5 bg-slate-50 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-orange-500 focus:border-orange-500 sm:text-sm transition-all" placeholder="Rechercher un client (nom, email)...">
        </form>

        <a href="{{ route('admin.clients.create') }}" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-orange-500/30 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Nouveau client
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xs font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Nom complet</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Téléphone</th>
                    <th class="px-6 py-4">Adresse</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($clients as $client)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 font-medium text-[#0f1e3c]">
                        {{ $client->first_name }} {{ $client->last_name }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $client->email }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">
                        {{ $client->phone ?: '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500 truncate max-w-[200px]">
                        {{ $client->address ?: '-' }}
                    </td>
                    <td class="px-6 py-4 text-right flex justify-end gap-3">
                        <a href="{{ route('admin.clients.edit', $client) }}" class="text-blue-500 hover:text-blue-700 font-bold text-sm">Modifier</a>
                        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Supprimer ce client ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">Aucun client trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($clients->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30">
            {{ $clients->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
