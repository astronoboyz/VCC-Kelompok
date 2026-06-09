@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-[2rem] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-500">Admin</p>
                <h1 class="mt-3 text-4xl font-black tracking-tight text-slate-900">{{ $title }}</h1>
            </div>
            <a href="{{ route('admin.packages.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:border-slate-300">Kembali</a>
        </div>

        <form method="POST" action="{{ $action }}" class="mt-8 grid gap-4 md:grid-cols-2">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-600">Nama Paket</label>
                <input type="text" name="name" value="{{ old('name', $package->name) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">CPU</label>
                <input type="text" name="cpu" value="{{ old('cpu', $package->cpu) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">RAM</label>
                <input type="text" name="ram" value="{{ old('ram', $package->ram) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Storage</label>
                <input type="text" name="storage" value="{{ old('storage', $package->storage) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Bandwidth</label>
                <input type="text" name="bandwidth" value="{{ old('bandwidth', $package->bandwidth) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-600">Harga</label>
                <input type="number" name="price" value="{{ old('price', $package->price) }}" step="0.01" min="0" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-indigo-400 focus:bg-white" required>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-600">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none focus:border-indigo-400 focus:bg-white">{{ old('description', $package->description) }}</textarea>
            </div>
            <label class="md:col-span-2 flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active)) class="rounded border-slate-300 text-indigo-600">
                Aktifkan paket
            </label>
            <div class="md:col-span-2">
                <button type="submit" class="rounded-2xl bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-500">Simpan</button>
            </div>
        </form>
    </div>
@endsection
