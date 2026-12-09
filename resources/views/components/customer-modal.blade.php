<!-- MODAL VERIFIKASI DATA PELANGGAN -->
<div id="customer-verify-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="customer-modal-title">
  <!-- Backdrop -->
  <div onclick="closeCustomerModal()" class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm transition-opacity"></div>

  <!-- Modal Card -->
  <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-200 z-10">
    <!-- Header -->
    <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
      <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0 mt-0.5">
          <i class="fa-solid fa-shield-check text-lg"></i>
        </div>
        <div>
          <h3 id="customer-modal-title" class="font-display font-bold text-lg text-slate-900 leading-tight">
            Verifikasi Data Pelanggan
          </h3>
          <p class="text-xs text-slate-500 mt-1 leading-relaxed">
            Wajib isi Nama &amp; No. HP aktif sebelum menekan <strong>Daftar Barang</strong> atau <strong>Tanya WA</strong> untuk mencegah user nakal / spam.
          </p>
        </div>
      </div>
      <button type="button" onclick="closeCustomerModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center shrink-0 transition-colors" aria-label="Tutup modal">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <!-- Selected Product Preview -->
    <div id="modal-product-preview" class="mt-4 p-3 rounded-xl bg-orange-50/80 border border-orange-200/80 flex items-center justify-between gap-2">
      <div class="flex items-center gap-2 min-w-0">
        <i id="modal-product-icon" class="fa-solid fa-oil-can text-orange-500 text-sm shrink-0"></i>
        <span id="modal-product-name" class="text-xs font-bold text-slate-800 truncate">
          Yamalube 0,8L (Rp 67.000)
        </span>
      </div>
      <span id="modal-action-badge" class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-700 text-[11px] font-bold shrink-0">
        Tanya WA / + Daftar
      </span>
    </div>

    <!-- Form -->
    <form id="customer-verify-form" onsubmit="submitCustomerVerification(event)" class="mt-4 space-y-4">
      <div>
        <label for="verify-name" class="block text-xs font-bold text-slate-700 mb-1.5">
          Nama Lengkap <span class="text-red-500">*</span>
        </label>
        <input
          type="text"
          id="verify-name"
          required
          placeholder="Contoh: Rian Hidayat"
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
        >
      </div>

      <div>
        <label for="verify-phone" class="block text-xs font-bold text-slate-700 mb-1.5">
          No. HP / WhatsApp Aktif <span class="text-red-500">*</span>
        </label>
        <div class="relative">
          <i class="fa-solid fa-phone text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input
            type="tel"
            id="verify-phone"
            required
            pattern="[0-9+\-\s]{8,20}"
            placeholder="0821-xxxx-xxxx"
            class="w-full pl-9 pr-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
          >
        </div>
      </div>

      <p class="text-[11px] text-slate-500 leading-relaxed">
        Data hanya digunakan admin untuk konfirmasi stok &amp; antrean bengkel.
      </p>

      <!-- Action Buttons -->
      <div class="pt-2 flex items-center justify-end gap-2.5">
        <button
          type="button"
          onclick="closeCustomerModal()"
          class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors"
        >
          Batal
        </button>
        <button
          type="submit"
          class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white text-xs font-bold shadow-md shadow-orange-500/25 flex items-center gap-1.5 transition-all"
        >
          <i class="fa-solid fa-circle-check"></i>
          <span>Simpan &amp; Lanjutkan</span>
        </button>
      </div>
    </form>
  </div>
</div>