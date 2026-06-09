@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Invoice</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900">{{ $order->invoice_number }}</h1>
        <p class="mt-4 text-slate-600">Pesanan berhasil dibuat dengan status <span class="font-semibold text-amber-600">{{ $order->status }}</span>.</p>

        <dl class="mt-8 space-y-3 text-sm text-slate-600">
            <div class="flex justify-between gap-4"><dt>Pelanggan</dt><dd>{{ $order->customer_name }}</dd></div>
            <div class="flex justify-between gap-4"><dt>Email</dt><dd>{{ $order->customer_email }}</dd></div>
            <div class="flex justify-between gap-4"><dt>Total</dt><dd class="font-semibold text-indigo-600">Rp{{ number_format($order->amount, 0, ',', '.') }}</dd></div>
        </dl>
    </div>
@endsection
