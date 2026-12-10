@extends('layouts.master-data')

@section('title', 'Master Data Cabang')
@section('subtitle', 'Kelola daftar cabang operasional Surabaya Motor di Ende.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="font-bold text-base text-slate-900 mb-4">
                {{ $editingBranch ? 'Edit Cabang' : 'Tambah Cabang Baru' }}
            </h2>

            <form method="POST" action="{{ $editingBranch ? route('master.branches.update', $editingBranch) : route('master.branches.store') }}" class="space-y-4">
                @csrf
                @if ($editingBranch)
                    @method('PUT')
                @endif

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kode Cabang *</label>
                    <input type="text" name="code" required value="{{ old('code', $editingBranch->code ?? '') }}" placeholder="CBG-01" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm uppercase">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Cabang *</label>
                    <input type="text" name="name" required value="{{ old('name', $editingBranch->name ?? '') }}" placeholder="Cabang Pusat Gatot Subroto" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Alamat *</label>
                    <input type="text" name="address" required value="{{ old('address', $editingBranch->address ?? '') }}" placeholder="Jl. Gatot Subroto, Ende" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">No. Telepon / WA</label>
                    <input type="text" name="phone" value="{{ old('phone', $editingBranch->phone ?? '') }}" placeholder="0821xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">
                </div>

                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $editingBranch->is_active ?? true) ? 'checked' : '' }} class="rounded accent-orange-500">
                    Cabang Aktif Beroperasi
                </label>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs">
                        {{ $editingBranch ? 'Simpan Perubahan' : 'Simpan Cabang' }}
                    </button>
                    @if ($editingBranch)
                        <a href="{{ route('master.branches.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                            Batal
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-8">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-900 text-slate-300 text-[11px] font-bold uppercase">
                            <th class="py-3.5 px-4">Kode</th>
                            <th class="py-3.5 px-4">Nama &amp; Alamat</th>
                            <th class="py-3.5 px-4">Telepon</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($branches as $branch)
                            <tr>
                                <td class="py-3.5 px-4 font-mono font-bold text-xs">{{ $branch->code }}</td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-900">{{ $branch->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $branch->address }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-600">{{ $branch->phone ?: '-' }}</td>
                                <td class="py-3.5 px-4">
                                    @if ($branch->is_active)
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-bold">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-600 text-xs font-bold">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                                    <a href="{{ route('master.branches.index', ['edit' => $branch->id]) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('master.branches.destroy', $branch) }}" class="inline-block" onsubmit="return confirm('Hapus cabang {{ $branch->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white text-xs font-bold">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-sm text-slate-400">Belum ada data cabang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection