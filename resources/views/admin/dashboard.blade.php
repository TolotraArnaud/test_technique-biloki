@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Vue d\'ensemble de votre activité')

@section('content')

<div class="space-y-8">

    {{-- ── Cartes de statistiques ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        {{-- Total produits --}}
        <a href="{{ route('admin.products.index') }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center gap-5 hover:shadow-md transition-shadow duration-200 group">
            <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-[#0f1e3c]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0v10l-8 4m0-10L4 7m8 10V7"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-widest">Produits</p>
                <p class="text-3xl font-bold text-[#0f1e3c] mt-0.5">{{ number_format($totalProducts) }}</p>
                <p class="text-xs text-slate-400 mt-1">références actives</p>
            </div>
        </a>

        {{-- Total clients --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center gap-5 hover:shadow-md transition-shadow duration-200">
            <div class="w-14 h-14 rounded-xl bg-violet-50 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-violet-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-widest">Clients</p>
                <p class="text-3xl font-bold text-[#0f1e3c] mt-0.5">{{ number_format($totalClients) }}</p>
                <p class="text-xs text-slate-400 mt-1">clients enregistrés</p>
            </div>
        </div>

        {{-- Produits en alerte --}}
        <a href="{{ route('admin.products.index') }}?alert=1" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center gap-5 hover:shadow-md transition-shadow duration-200 group">
            <div class="w-14 h-14 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-widest">Alertes stock</p>
                <p class="text-3xl font-bold text-red-500 mt-0.5">{{ number_format($alertProducts) }}</p>
                <p class="text-xs text-slate-400 mt-1">sous le seuil d'alerte</p>
            </div>
        </a>

        {{-- Valeur du stock --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center gap-5 hover:shadow-md transition-shadow duration-200">
            <div class="w-14 h-14 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-widest">Valeur stock</p>
                <p class="text-3xl font-bold text-orange-500 mt-0.5">{{ number_format($stockValue, 2, ',', ' ') }} €</p>
                <p class="text-xs text-slate-400 mt-1">valeur totale (prix × qté)</p>
            </div>
        </div>

    </div>

    {{-- ── Bandeau d'alerte si des produits sont en dessous du seuil ── --}}
    @if ($alertProducts > 0)
        <div class="flex items-start gap-3 rounded-2xl border border-orange-200 bg-orange-50 px-5 py-4 text-sm text-orange-800">
            <svg class="mt-0.5 w-5 h-5 shrink-0 text-orange-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <p class="font-semibold">Attention — stock faible</p>
                <p class="mt-0.5 text-orange-700">
                    {{ $alertProducts }} produit{{ $alertProducts > 1 ? 's' : '' }} {{ $alertProducts > 1 ? 'sont' : 'est' }}
                    en dessous du seuil d'alerte. Pensez à réapprovisionner.
                </p>
            </div>
        </div>
    @endif

</div>

@endsection
