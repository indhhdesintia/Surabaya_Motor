@extends('layouts.master-data')

@section('title', 'Master Data Kategori')
@section('subtitle', 'Kelola kategori suku cadang seperti Oli, Ban Dalam, dan Kampas Rem.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="font-bold text-base text-slate-900 mb-4">
                {{ $editingCategory ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
            </h2>

            <form method="POST" action="{{ $editingCategory ? route('master.categories.update', $editingCategory) : route('master.categories.store') }}" class="space-y-4">
                @csrf
                @if ($editingCategory)
                    @method('PUT')
                @endif

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Kategori *</label>
                    <input type="text" name="name" required value="{{ old('name', $editingCategory->name ?? '') }}" placeholder="Contoh: Oli Mesin" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Slug (Opsional)</label>
                    <input type="text" name="slug" value="{{ old('slug', $editingCategory->slug ?? '') }}" placeholder="otomatis-dari-nama" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Keterangan</label>
                    <textarea name="description" rows="2" placeholder="Catatan kategori..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">{{ old('description', $editingCategory->description ?? '') }}</textarea>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs">
                        {{ $editingCategory ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                    </button>
                    @if ($editingCategory)
                        <a href="{{ route('master.categories.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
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
                            <th class="py-3.5 px-4">Nama Kategori</th>
                            <th class="py-3.5 px-4">Slug</th>
                            <th class="py-3.5 px-4 text-center">Jumlah Sparepart</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-900">{{ $category->name }}</p>
                                    @if ($category->description)
                                        <p class="text-xs text-slate-500">{{ $category->description }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-slate-500">{{ $category->slug }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-xs">{{ $category->spareparts_count ?? $category->spareparts()->count() }}</td>
                                <td class="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                                    <a href="{{ route('master.categories.index', ['edit' => $category->id]) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('master.categories.destroy', $category) }}" class="inline-block" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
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
                                <td colspan="4" class="py-8 text-center text-sm text-slate-400">Belum ada data kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection