@extends('layouts.app')

@section('content')
    <a href="{{ route('home') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">&larr; Kembali ke katalog</a>

    <div class="mt-6 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Package Detail</p>
                <h1 class="mt-3 text-4xl font-black tracking-tight text-slate-900">{{ $package->name }}</h1>
                <p class="mt-4 max-w-3xl text-slate-600">{{ $package->description }}</p>
            </div>
            <div class="rounded-3xl bg-indigo-50 px-5 py-4 ring-1 ring-indigo-100">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-500">Price</p>
                <p class="mt-2 text-3xl font-black tracking-tight text-indigo-600">Rp{{ number_format($package->price, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4"><p class="text-xs uppercase tracking-[0.2em] text-slate-500">CPU</p><p class="mt-2 text-xl font-bold text-slate-900">{{ $package->cpu }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4"><p class="text-xs uppercase tracking-[0.2em] text-slate-500">RAM</p><p class="mt-2 text-xl font-bold text-slate-900">{{ $package->ram }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4"><p class="text-xs uppercase tracking-[0.2em] text-slate-500">Storage</p><p class="mt-2 text-xl font-bold text-slate-900">{{ $package->storage }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4"><p class="text-xs uppercase tracking-[0.2em] text-slate-500">Bandwidth</p><p class="mt-2 text-xl font-bold text-slate-900">{{ $package->bandwidth }}</p></div>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('orders.create', $package) }}" class="rounded-2xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm hover:bg-indigo-500">Pesan Sekarang</a>
            <a href="{{ route('vps.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-700 shadow-sm hover:border-slate-300 hover:text-slate-900">Kembali ke katalog</a>
        </div>
    </div>
@endsection
