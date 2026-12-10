@extends('layouts.master-data')

@section('title', 'Master Data Sparepart & Stok Cabang')
@section('subtitle', 'Kelola katalog barang, harga modal, harga jual, ongkos pasang, dan stok tiap cabang.')

@section('content')
<div class="space-y-6">
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
            <p class="font-bold mb-1">Periksa kembali isian form:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-bold text-base text-slate-900 mb-4">
            {{ $editingSparepart ? 'Edit Sparepart: ' . $editingSparepart->name : 'Tambah Sparepart Baru' }}
        </h2>

        <form method="POST" action="{{ $editingSparepart ? route('master.spareparts.update', $editingSparepart) : route('master.spareparts.store') }}" class="space-y-4">
            @csrf
            @if ($editingSparepart)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">SKU *</label>
                    <input
                        type="text"
                        name="sku"
                        required
                        value="{{ old('sku', $editingSparepart->sku ?? '') }}"
                        placeholder="SM-OLI-001"
                        oninput="this.value = this.value.toUpperCase()"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm uppercase focus:outline-none focus:border-orange-500"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kategori *</label>
                    <select
                        name="category_id"
                        required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ (string) old('category_id', $editingSparepart->category_id ?? '') === (string) $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Barang *</label>
                    <input
                        type="text"
                        name="name"
                        required
                        value="{{ old('name', $editingSparepart->name ?? '') }}"
                        placeholder="Contoh: Yamalube 0,8L"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Harga Modal (Rp) *</label>
                    <input
                        type="number"
                        name="cost_price"
                        required
                        min="0"
                        step="1"
                        value="{{ old('cost_price', $editingSparepart->cost_price ?? 0) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Harga Jual (Rp) *</label>
                    <input
                        type="number"
                        name="selling_price"
                        required
                        min="0"
                        step="1"
                        value="{{ old('selling_price', $editingSparepart->selling_price ?? 0) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Ongkos Pasang (Rp) *</label>
                    <input
                        type="number"
                        name="install_fee"
                        required
                        min="0"
                        step="1"
                        value="{{ old('install_fee', $editingSparepart->install_fee ?? 3000) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Satuan *</label>
                    <input
                        type="text"
                        name="unit"
                        required
                        value="{{ old('unit', $editingSparepart->unit ?? 'Botol') }}"
                        placeholder="Botol / Pcs / Set"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                    >
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Keterangan</label>
                <input
                    type="text"
                    name="description"
                    value="{{ old('description', $editingSparepart->description ?? '') }}"
                    placeholder="Catatan tambahan barang (opsional)"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                >
            </div>

            @unless ($editingSparepart)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="text-xs font-bold uppercase text-slate-600 mb-2.5">Stok Awal Tiap Cabang</p>
                    @if ($branches->isEmpty())
                        <p class="text-xs text-slate-500">Belum ada data cabang. Tambahkan cabang terlebih dahulu di menu Cabang.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach ($branches as $branch)
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                                        {{ $branch->name }} ({{ $branch->code }})
                                    </label>
                                    <input
                                        type="number"
                                        name="branch_stocks[{{ $branch->id }}]"
                                        min="0"
                                        step="1"
                                        value="{{ old('branch_stocks.' . $branch->id, 0) }}"
                                        class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-sm focus:outline-none focus:border-orange-500"
                                    >
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endunless

            <div class="flex flex-wrap items-center justify-end gap-2 pt-2">
                @if ($editingSparepart)
                    <a href="{{ route('master.spareparts.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                        Batal
                    </a>
                @endif
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs cursor-pointer">
                    {{ $editingSparepart ? 'Simpan Perubahan' : 'Simpan Sparepart' }}
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-900 text-slate-300 text-[11px] font-bold uppercase">
                        <th class="py-3.5 px-4">SKU &amp; Barang</th>
                        <th class="py-3.5 px-4">Harga &amp; Ongkos</th>
                        <th class="py-3.5 px-4">Stok Per Cabang</th>
                        <th class="py-3.5 px-4">Atur Stok</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($spareparts as $sparepart)
                        <tr>
                            <td class="py-3.5 px-4">
                                <span class="font-mono text-xs font-bold text-slate-500">{{ $sparepart->sku }}</span>
                                <p class="font-bold text-slate-900">{{ $sparepart->name }}</p>
                                <span class="text-xs text-slate-400">
                                    {{ $sparepart->category->name ?? '-' }} &bull; {{ $sparepart->unit }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-xs space-y-0.5">
                                <p class="font-bold text-slate-900">Jual: Rp {{ number_format((float) $sparepart->selling_price, 0, ',', '.') }} / {{ $sparepart->unit }}</p>
                                <p class="text-slate-500">Modal: Rp {{ number_format((float) $sparepart->cost_price, 0, ',', '.') }}</p>
                                <p class="text-orange-600 font-semibold">+ Ongkos Rp {{ number_format((float) $sparepart->install_fee, 0, ',', '.') }}</p>
                            </td>

                            <td class="py-3.5 px-4 text-xs space-y-1">
                                @forelse ($branches as $branch)
                                    @php
                                        $pivotBranch = $sparepart->branches->firstWhere('id', $branch->id);
                                        $qty = $pivotBranch ? (int) $pivotBranch->pivot->stock : 0;
                                    @endphp
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-slate-600">{{ $branch->code }}:</span>
                                        <span class="font-bold {{ $qty <= 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $qty }} {{ $sparepart->unit }}</span>
                                    </div>
                                @empty
                                    <span class="text-slate-400">Belum ada cabang</span>
                                @endforelse
                            </td>

                            <td class="py-3.5 px-4">
                                @if ($branches->isNotEmpty())
                                    <form method="POST" action="{{ route('master.spareparts.stock', $sparepart) }}" class="flex flex-wrap items-center gap-1.5 text-xs">
                                        @csrf
                                        <select name="branch_id" required class="px-2 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->code }}</option>
                                            @endforeach
                                        </select>
                                        <select name="mode" required class="px-2 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                                            <option value="add">+ Tambah</option>
                                            <option value="subtract">- Kurangi</option>
                                            <option value="set">= Set Stok</option>
                                        </select>
                                        <input type="number" name="quantity" required min="0" step="1" value="1" class="w-16 px-2 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-orange-500 text-white font-bold text-xs cursor-pointer">
                                            Update
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('master.spareparts.index', ['edit' => $sparepart->id]) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">
                                    Edit
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('master.spareparts.destroy', $sparepart) }}"
                                    class="inline-block"
                                    onsubmit="return confirm('Hapus sparepart ' + {{ json_encode($sparepart->name) }} + '?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-slate-400">Belum ada data sparepart.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection