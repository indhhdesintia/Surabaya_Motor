<!-- MODAL NOTA TRANSAKSI -->
<div id="receipt-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="receipt-modal-title">
  <!-- Backdrop -->
  <div onclick="closeReceiptModal()" class="no-print absolute inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity"></div>

  <!-- Modal Card -->
  <div id="receipt-print-area" class="relative w-full max-w-md rounded-2xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-200 z-10 text-slate-800">
    <!-- Header Bengkel -->
    <div class="text-center pb-4 border-b border-dashed border-slate-300">
      <h3 id="receipt-modal-title" class="font-extrabold text-lg tracking-wide text-slate-900 uppercase">
        SURABAYA MOTOR
      </h3>
      <p class="text-xs text-slate-500 mt-0.5">Pusat Servis &amp; Suku Cadang Motor Ende</p>
      <p class="text-[11px] text-slate-500 mt-0.5">Jl. Gatot Subroto, Ende Timur | WA: +62 812-4641-5343</p>
    </div>

    <!-- Meta Transaksi -->
    <div class="py-3.5 border-b border-dashed border-slate-300 space-y-1.5 text-xs">
      <div class="flex items-center justify-between">
        <span class="text-slate-500">No. Nota:</span>
        <span id="receipt-number" class="font-bold text-slate-900">TRX-2026-113</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-slate-500">Tanggal:</span>
        <span id="receipt-date" class="font-medium text-slate-800">9/12/2026 13.18 WITA</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-slate-500">Pelanggan:</span>
        <span id="receipt-customer-name" class="font-semibold text-slate-900">Pelanggan Umum</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-slate-500">No. WA Pelanggan:</span>
        <span id="receipt-customer-phone" class="font-semibold text-emerald-700">-</span>
      </div>
    </div>

    <!-- Daftar Item -->
    <div id="receipt-items-list" class="py-3.5 border-b border-dashed border-slate-300 space-y-2.5 text-xs">
      <!-- Dirender otomatis lewat JavaScript -->
    </div>

    <!-- Ringkasan Pembayaran -->
    <div class="py-3.5 border-b border-dashed border-slate-300 space-y-1.5 text-xs">
      <div class="flex items-center justify-between pt-0.5">
        <span class="font-extrabold text-sm text-slate-900 uppercase">TOTAL BAYAR</span>
        <span id="receipt-total" class="font-extrabold text-base text-slate-900">Rp 0</span>
      </div>
      <div class="flex items-center justify-between text-slate-600">
        <span>Tunai</span>
        <span id="receipt-cash" class="font-medium text-slate-800">Rp 0</span>
      </div>
      <div class="flex items-center justify-between text-slate-600">
        <span>Kembalian</span>
        <span id="receipt-change" class="font-medium text-slate-800">Rp 0</span>
      </div>
    </div>

    <!-- Footer Struk -->
    <div class="pt-4 pb-5 text-center text-[11px] text-slate-500 leading-relaxed">
      <p class="font-semibold text-slate-700">Terima kasih atas kunjungan Anda!</p>
      <p>Melayani setiap hari pukul 08.00 - 18.00 WITA.</p>
    </div>

    <!-- Tombol Aksi -->
    <div class="no-print space-y-2.5">
      <div class="grid grid-cols-2 gap-2.5">
        <button
          type="button"
          onclick="printReceipt()"
          class="py-3 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-2 transition-colors"
        >
          <i class="fa-solid fa-print"></i>
          <span>Cetak / Print Nota</span>
        </button>

        <button
          type="button"
          onclick="sendReceiptViaWhatsApp()"
          class="py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-md shadow-emerald-600/20 transition-colors"
        >
          <i class="fa-brands fa-whatsapp text-base"></i>
          <span>Kirim Nota WA</span>
        </button>
      </div>

      <button
        type="button"
        onclick="closeReceiptModal()"
        class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors"
      >
        Tutup
      </button>
    </div>
  </div>
</div>

<style>
  @media print {
    body * {
      visibility: hidden !important;
    }
    #receipt-modal,
    #receipt-print-area,
    #receipt-print-area * {
      visibility: visible !important;
    }
    #receipt-modal {
      position: static !important;
      display: block !important;
      padding: 0 !important;
      background: transparent !important;
    }
    #receipt-print-area {
      position: static !important;
      max-width: 100% !important;
      width: 100% !important;
      box-shadow: none !important;
      border: none !important;
      padding: 0 !important;
    }
    .no-print {
      display: none !important;
    }
  }
</style>

<script>
  let currentReceiptData = null;

  function formatIdr(amount) {
    return new Intl.NumberFormat("id-ID", {
      style: "currency",
      currency: "IDR",
      minimumFractionDigits: 0
    }).format(Number(amount || 0));
  }

  // Mengubah 0821xxxx / +62821xxxx / 0821-xxxx menjadi 62821xxxx
  function normalizeWaNumber(rawPhone) {
    if (!rawPhone) return "";
    let digits = String(rawPhone).replace(/\D/g, "");
    if (!digits) return "";
    if (digits.startsWith("0")) {
      digits = "62" + digits.slice(1);
    }
    return digits;
  }

  /**
   * Panggil fungsi ini saat transaksi selesai untuk menampilkan modal nota.
   * Contoh pemanggilan:
   * openReceiptModal({
   *   number: 'TRX-2026-113',
   *   date: '9/12/2026 13.18 WITA',
   *   customerName: 'Indah',
   *   customerPhone: '082144021927',
   *   items: [{ name: 'Yamalube 1 Liter', qty: 1, price: 82000 }],
   *   total: 82000,
   *   cash: 85000,
   *   change: 3000
   * });
   */
  function openReceiptModal(data) {
    currentReceiptData = data;

    document.getElementById("receipt-number").textContent = data.number || "-";
    document.getElementById("receipt-date").textContent = data.date || "-";
    document.getElementById("receipt-customer-name").textContent = data.customerName || "Pelanggan Umum";
    document.getElementById("receipt-customer-phone").textContent = data.customerPhone || "-";

    const itemsContainer = document.getElementById("receipt-items-list");
    const items = Array.isArray(data.items) ? data.items : [];

    itemsContainer.innerHTML = items.map(item => {
      const qty = Number(item.qty || 1);
      const price = Number(item.price || 0);
      const subtotal = item.subtotal !== undefined ? Number(item.subtotal) : qty * price;

      return `
        <div>
          <p class="font-bold text-slate-900">${item.name}</p>
          <div class="flex items-center justify-between text-slate-600 mt-0.5">
            <span>${qty} x ${formatIdr(price)}</span>
            <span class="font-semibold text-slate-900">${formatIdr(subtotal)}</span>
          </div>
        </div>
      `;
    }).join("");

    document.getElementById("receipt-total").textContent = formatIdr(data.total);
    document.getElementById("receipt-cash").textContent = formatIdr(data.cash);
    document.getElementById("receipt-change").textContent = formatIdr(data.change);

    const modal = document.getElementById("receipt-modal");
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }

  function closeReceiptModal() {
    const modal = document.getElementById("receipt-modal");
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }

  function printReceipt() {
    window.print();
  }

  function sendReceiptViaWhatsApp() {
    if (!currentReceiptData) return;

    const targetPhone = normalizeWaNumber(currentReceiptData.customerPhone);
    if (!targetPhone) {
      alert("Nomor WhatsApp pelanggan belum tertera atau tidak valid. Silakan isi nomor WA pelanggan terlebih dahulu.");
      return;
    }

    const items = Array.isArray(currentReceiptData.items) ? currentReceiptData.items : [];
    const itemLines = items.map((item, index) => {
      const qty = Number(item.qty || 1);
      const price = Number(item.price || 0);
      const subtotal = item.subtotal !== undefined ? Number(item.subtotal) : qty * price;
      return `${index + 1}. *${item.name}*\n   ${qty} x ${formatIdr(price)} = *${formatIdr(subtotal)}*`;
    }).join("\n");

    const message =
      `*SURABAYA MOTOR*\n` +
      `Pusat Servis & Suku Cadang Motor Ende\n` +
      `Jl. Gatot Subroto, Ende Timur\n` +
      `--------------------------------\n` +
      `No. Nota  : *${currentReceiptData.number || "-"}*\n` +
      `Tanggal   : ${currentReceiptData.date || "-"}\n` +
      `Pelanggan : ${currentReceiptData.customerName || "Pelanggan Umum"}\n` +
      `--------------------------------\n` +
      `${itemLines}\n` +
      `--------------------------------\n` +
      `*TOTAL BAYAR : ${formatIdr(currentReceiptData.total)}*\n` +
      `Tunai       : ${formatIdr(currentReceiptData.cash)}\n` +
      `Kembalian   : ${formatIdr(currentReceiptData.change)}\n` +
      `--------------------------------\n` +
      `Terima kasih atas kunjungan Anda!\n` +
      `Melayani setiap hari pukul 08.00 - 18.00 WITA.`;

    const waUrl = `https://wa.me/${targetPhone}?text=${encodeURIComponent(message)}`;
    window.open(waUrl, "_blank", "noopener,noreferrer");
  }
</script>