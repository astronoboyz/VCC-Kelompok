@extends('layouts.app')

@section('content')
    @php
        $firstPackage = \App\Models\Package::first();
    @endphp

    <div class="rounded-[1.25rem] border border-slate-200 bg-white p-6 sm:p-8 shadow-soft w-full">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="mb-6 flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Dashboard</p>
                <h1 class="mt-3 text-2xl sm:text-5xl font-black tracking-tight text-slate-900">Panel User VPS</h1>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full sm:w-auto rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:border-slate-300">Logout</button>
            </form>
        </div>

        <div class="mt-6 grid gap-4 grid-cols-1 sm:grid-cols-2">
            <a href="{{ route('vps.index') }}" class="rounded-lg sm:rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-slate-300 hover:bg-white flex flex-col justify-between">
                <div>
                    <p class="text-sm text-slate-500">Katalog VPS</p>
                    <p class="mt-2 text-lg font-semibold text-indigo-600">Pilih paket dan pesan</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <span class="text-xs text-slate-400">Lihat semua paket</span>
                </div>
            </a>
            <div class="rounded-lg sm:rounded-2xl border border-slate-200 bg-slate-50 p-5 flex flex-col justify-between">
                <div>
                    <p class="text-sm text-slate-500">Akun aktif</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ auth()->user()->email }}</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    @if($firstPackage)
                        <a href="{{ route('orders.create', $firstPackage) }}" class="inline-block rounded-full bg-indigo-600 px-4 py-2 text-xs font-semibold text-white">Buat Order</a>
                    @else
                        <a href="{{ route('vps.index') }}" class="inline-block rounded-full bg-indigo-600 px-4 py-2 text-xs font-semibold text-white">Lihat Paket</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-8">
            <h2 class="text-lg sm:text-xl font-semibold text-slate-900">Riwayat Order</h2>
            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200 bg-white">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Invoice</th>
                            <th class="px-4 py-3">Paket</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $order->invoice_number }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $order->package?->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $order->status === 'pending' ? 'bg-amber-50 text-amber-700' : ($order->status === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-900">Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @if ($order->status === 'pending')
                                        <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                                            @csrf
                                            <button type="submit" class="rounded-full border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

