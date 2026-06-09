@extends('layouts.app')

@section('content')
    <div class="rounded-lg sm:rounded-[1.5rem] border border-slate-200 bg-white p-6 sm:p-8 shadow-soft">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Admin Dashboard</p>
        <h1 class="mt-3 text-2xl sm:text-4xl font-black tracking-tight text-slate-900">Panel Admin VPS</h1>
        <p class="mt-4 max-w-2xl text-slate-600">Halaman admin untuk mengelola paket, order, dan akun user.</p>

        <div class="mt-6 grid gap-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-3">
            <a href="{{ route('vps.index') }}" class="rounded-lg sm:rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-slate-300 hover:bg-white flex flex-col justify-between">
                <p class="text-sm text-slate-500">Katalog</p>
                <p class="mt-2 text-lg font-semibold text-indigo-600">Lihat paket VPS</p>
            </a>
            <a href="{{ route('admin.packages.index') }}" class="rounded-lg sm:rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-slate-300 hover:bg-white flex flex-col justify-between">
                <p class="text-sm text-slate-500">Manajemen</p>
                <p class="mt-2 text-lg font-semibold text-indigo-600">Atur paket VPS</p>
            </a>
            <div class="rounded-lg sm:rounded-2xl border border-slate-200 bg-slate-50 p-5 flex flex-col justify-between">
                <p class="text-sm text-slate-500">Login aktif</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ auth()->user()->email }}</p>
            </div>
            <div class="rounded-lg sm:rounded-2xl border border-slate-200 bg-slate-50 p-5 flex flex-col justify-between">
                <p class="text-sm text-slate-500">Role</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ auth()->user()->role }}</p>
            </div>
        </div>
    </div>
@endsection