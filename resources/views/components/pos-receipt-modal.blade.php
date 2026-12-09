<!-- MODAL BUKTI NOTA TRANSAKSI -->
<div id="pos-receipt-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="pos-receipt-title">
  <div onclick="closePosReceiptModal()" class="no-print absolute inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity"></div>

  <div id="pos-receipt-print-area" class="relative w-full max-w-md rounded-2xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-200 z-10 text-slate-800">
    <!-- Header Bengkel -->
    <div class="text-center pb-4 border-b border-dashed border-slate-300">
      <h3 id="pos-receipt-title" class="font-extrabold text-lg tracking-wide text-slate-900 uppercase">
        SURABAYA MOTOR
      </h3>
      <p class="text-xs text-slate-500 mt-0.5">Pusat Servis &amp; Suku Cadang Motor Ende</p>
      <p class="text-[11px] text-slate-500 mt-0.5">Jl. Gatot Subroto, Ende Timur | WA: +62 812-4641-5343</p>
    </div>

    <!-- Identitas Nota & Pelanggan -->
    <div class="py-3.5 border-b border-dashed border-slate-300 space-y-1.5 text-xs">
      <div class="flex items-center justify-between">
        <span class="text-slate-500">No. Nota:</span>
        <span id="pos-receipt-number" class="font-bold text-slate-900">-</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-slate-500">Tanggal:</span>
        <span id="pos-receipt-date" class="font-medium text-slate-800">-</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-slate-500">Pelanggan:</span>
        <span id="pos-receipt-customer-name" class="font-semibold text-slate-900">-</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-slate-500">No. WA Tujuan:</span>
        <span id="pos-receipt-customer-phone" class="font-semibold text-emerald-700">-</span>
      </div>
    </div>

    <!-- Rincian Barang / Jasa -->
    <div id="pos-receipt-items" class="py-3.5 border-b border-dashed border-slate-300 space-y-2.5 text-xs"></div>

    <!-- Total & Pembayaran -->
    <div class="py-3.5 border-b border-dashed border-slate-300 space-y-1.5 text-xs">
      <div class="flex items-center justify-between pt-0.5">
        <span class="font-extrabold text-sm text-slate-900 uppercase">TOTAL BAYAR</span>
        <span id="pos-receipt-total" class="font-extrabold text-base text-slate-900">Rp 0</span>
      </div>
      <div class="flex items-center justify-between text-slate-600">
        <span>Tunai</span>
        <span id="pos-receipt-cash" class="font-medium text-slate-800">Rp 0</span>
      </div>
      <div class="flex items-center justify-between text-slate-600">
        <span>Kembalian</span>
        <span id="pos-receipt-change" class="font-medium text-slate-800">Rp 0</span>
      </div>
    </div>

    <!-- Penutup Nota -->
    <div class="pt-4 pb-5 text-center text-[11px] text-slate-500 leading-relaxed">
      <p class="font-semibold text-slate-700">Terima kasih atas kunjungan Anda!</p>
      <p>Melayani setiap hari pukul 08.00 - 18.00 WITA.</p>
    </div>

    <!-- Tombol Aksi -->
    <div class="no-print space-y-2.5">
      <div class="grid grid-cols-2 gap-2.5">
        <button
          type="button"
          onclick="printPosReceipt()"
          class="py-3 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-2 transition-colors"
        >
          <i class="fa-solid fa-print"></i>
          <span>Cetak / Print Nota</span>
        </button>

        <button
          type="button"
          onclick="sendPosReceiptViaWA()"
          class="py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-md shadow-emerald-600/20 transition-colors"
        >
          <i class="fa-brands fa-whatsapp text-base"></i>
          <span>Kirim Nota WA</span>
        </button>
      </div>

      <button
        type="button"
        onclick="closePosReceiptModal()"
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
    #pos-receipt-modal,
    #pos-receipt-print-area,
    #pos-receipt-print-area * {
      visibility: visible !important;
    }
    #pos-receipt-modal {
      position: static !important;
      display: block !important;
      padding: 0 !important;
      background: transparent !important;
    }
    #pos-receipt-print-area {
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
  let activePosReceipt = null;

  function formatPosRupiah(amount) {
    return new Intl.NumberFormat("id-ID", {
      style: "currency",
      currency: "IDR",
      minimumFractionDigits: 0
    }).format(Number(amount || 0));
  }

  function formatCustomerWaNumber(phone) {
    if (!phone) return "";
    let digits = String(phone).replace(/\D/g, "");
    if (!digits) return "";
    if (digits.startsWith("0")) {
      digits = "62" + digits.slice(1);
    }
    return digits;
  }

  function openPosReceiptModal(transaction) {
    activePosReceipt = transaction;

    document.getElementById("pos-receipt-number").textContent = transaction.number || "-";
    document.getElementById("pos-receipt-date").textContent = transaction.date || "-";
    document.getElementById("pos-receipt-customer-name").textContent = transaction.customerName || "Pelanggan";
    document.getElementById("pos-receipt-customer-phone").textContent = transaction.customerPhone || "-";

    const items = Array.isArray(transaction.items) ? transaction.items : [];
    document.getElementById("pos-receipt-items").innerHTML = items.map(item => {
      const qty = Number(item.qty || 1);
      const price = Number(item.price || 0);
      const subtotal = item.subtotal !== undefined ? Number(item.subtotal) : qty * price;

      return `
        <div>
          <p class="font-bold text-slate-900">${item.name}</p>
          <div class="flex items-center justify-between text-slate-600 mt-0.5">
            <span>${qty} x ${formatPosRupiah(price)}</span>
            <span class="font-semibold text-slate-900">${formatPosRupiah(subtotal)}</span>
          </div>
        </div>
      `;
    }).join("");

    document.getElementById("pos-receipt-total").textContent = formatPosRupiah(transaction.total);
    document.getElementById("pos-receipt-cash").textContent = formatPosRupiah(transaction.cash);
    document.getElementById("pos-receipt-change").textContent = formatPosRupiah(transaction.change);

    const modal = document.getElementById("pos-receipt-modal");
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }

  function closePosReceiptModal() {
    const modal = document.getElementById("pos-receipt-modal");
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }

  function printPosReceipt() {
    window.print();
  }

  function sendPosReceiptViaWA() {
    if (!activePosReceipt) return;

    const targetWa = formatCustomerWaNumber(activePosReceipt.customerPhone);
    if (!targetWa) {
      alert("No. WhatsApp pelanggan belum terdaftar atau kosong. Silakan isi nomor WA pelanggan terlebih dahulu.");
      return;
    }

    const items = Array.isArray(activePosReceipt.items) ? activePosReceipt.items : [];
    const lines = items.map((item, idx) => {
      const qty = Number(item.qty || 1);
      const price = Number(item.price || 0);
      const subtotal = item.subtotal !== undefined ? Number(item.subtotal) : qty * price;
      return `${idx + 1}. *${item.name}* (${qty} x ${formatPosRupiah(price)}) = *${formatPosRupiah(subtotal)}*`;
    }).join("\n");

    const buktiNota =
      `*BUKTI NOTA TRANSAKSI - SURABAYA MOTOR*\n` +
      `Jl. Gatot Subroto, Ende Timur\n` +
      `================================\n` +
      `No. Nota  : *${activePosReceipt.number || "-"}*\n` +
      `Tanggal   : ${activePosReceipt.date || "-"}\n` +
      `Pelanggan : ${activePosReceipt.customerName || "Pelanggan"}\n` +
      `No. WA    : ${activePosReceipt.customerPhone || "-"}\n` +
      `================================\n` +
      `Rincian Item:\n${lines}\n` +
      `================================\n` +
      `*TOTAL BAYAR : ${formatPosRupiah(activePosReceipt.total)}*\n` +
      `Tunai       : ${formatPosRupiah(activePosReceipt.cash)}\n` +
      `Kembalian   : ${formatPosRupiah(activePosReceipt.change)}\n` +
      `================================\n` +
      `Terima kasih telah bertransaksi di Surabaya Motor Ende!`;

    const url = `https://wa.me/${targetWa}?text=${encodeURIComponent(buktiNota)}`;
    window.open(url, "_blank", "noopener,noreferrer");
  }
</script>