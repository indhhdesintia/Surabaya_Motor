<footer id="kontak" class="bg-slate-950 text-slate-300 border-t border-slate-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
      <div class="space-y-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center">
            <i class="fa-solid fa-gear text-white text-lg"></i>
          </div>
          <span class="font-display font-extrabold text-xl text-white">SURABAYA <span class="text-orange-500">MOTOR</span></span>
        </div>
        <p class="text-sm text-slate-400 leading-relaxed">
          Berdiri sejak 2003 di Ende, NTT. Pusat servis motor harian & penyedia suku cadang lengkap dengan dukungan dua cabang operasional.
        </p>
      </div>

      <div>
        <h4 class="text-white font-bold text-base mb-4">Jam Operasional</h4>
        <ul class="space-y-2.5 text-sm text-slate-400">
          <li class="flex justify-between"><span>Setiap Hari Kerja:</span> <span class="text-white font-medium">08.00 - 18.00 WITA</span></li>
          <li class="text-xs text-orange-400">*Jam tutup fleksibel hingga servis selesai</li>
        </ul>
      </div>

      <div>
        <h4 class="text-white font-bold text-base mb-4">Lokasi Bengkel</h4>
        <p class="text-sm text-slate-400 leading-relaxed flex items-start gap-2.5">
          <i class="fa-solid fa-location-dot text-orange-500 mt-1"></i>
          <span>Jl. Gatot Subroto, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende, Nusa Tenggara Timur</span>
        </p>
        <p class="text-sm text-slate-400 mt-3 flex items-center gap-2.5">
          <i class="fa-solid fa-phone text-orange-500"></i>
          <span>+62 812-4641-5343</span>
        </p>
      </div>

      <div>
        <h4 class="text-white font-bold text-base mb-4">Menu Cepat</h4>
        <ul class="space-y-2 text-sm text-slate-400">
          <li><a href="#tentang" class="hover:text-orange-400 transition-colors">Sejarah & Profil 5 Mekanik</a></li>
          <li><a href="#layanan" class="hover:text-orange-400 transition-colors">Daftar Ongkos Jasa Pasang</a></li>
          <li><a href="#katalog" class="hover:text-orange-400 transition-colors">Katalog 18 Barang Resmi</a></li>
          <li><a href="#booking" class="hover:text-orange-400 transition-colors">Booking Antrean Servis</a></li>
        </ul>
      </div>
    </div>

    <div class="mt-12 pt-8 border-t border-slate-900 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
      <p>&copy; 2026 Surabaya Motor Ende. Hak Cipta Dilindungi Undang-Undang.</p>
      <p>Sistem Informasi & Profil Digital UMKM Surabaya Motor</p>
    </div>
  </div>
</footer>

<!-- FLOATING WHATSAPP BUTTON -->
<a
  href="https://wa.me/6282144780588?text=Halo%20Admin%20Surabaya%20Motor%20Ende,%20saya%20ingin%20bertanya%20mengenai%20servis%20/%20stok%20barang."
  target="_blank"
  rel="noopener noreferrer"
  class="fixed bottom-6 right-6 z-40 bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-3.5 rounded-full shadow-2xl shadow-emerald-500/40 flex items-center gap-2.5 font-bold text-sm transition-transform hover:scale-105"
>
  <i class="fa-brands fa-whatsapp text-2xl"></i>
  <span class="hidden sm:inline">Chat Admin WA</span>
</a>
```[cite: 2]

```blade
<div id="toast" class="fixed bottom-24 right-6 z-50 transform translate-y-10 opacity-0 pointer-events-none transition-all duration-300 bg-slate-900 text-white px-5 py-3.5 rounded-xl shadow-xl border border-slate-700 flex items-center gap-3 text-sm font-medium">
  <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
  <span id="toast-message">Barang ditambahkan!</span>
</div>