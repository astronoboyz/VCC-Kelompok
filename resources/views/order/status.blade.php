@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Status Pembayaran</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900">{{ $order->invoice_number }}</h1>
        <p class="mt-4 text-slate-600">Status terakhir pesanan: <span class="font-semibold text-indigo-600">{{ $order->status }}</span>.</p>
    </div>
@endsection
