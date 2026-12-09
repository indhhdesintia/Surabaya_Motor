<header class="sticky top-0 z-40 bg-brand-dark/95 backdrop-blur-md border-b border-slate-800 text-white shadow-lg">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">
      <!-- Logo -->
      <a href="#beranda" class="flex items-center gap-3 group">
        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-105 transition-transform">
          <i class="fa-solid fa-gear text-white text-xl animate-[spin_10s_linear_infinite]"></i>
        </div>
        <div>
          <span class="font-display font-extrabold text-xl tracking-tight text-white block leading-none">SURABAYA <span class="text-orange-500">MOTOR</span></span>
          <span class="text-[11px] text-slate-400 font-medium tracking-wider uppercase">Sejak 2003 • Ende, NTT</span>
        </div>
      </a>

      <!-- Desktop Menu -->
      <nav class="hidden lg:flex items-center space-x-6 text-sm font-medium">
        <a href="#beranda" class="text-slate-300 hover:text-orange-400 transition-colors">Beranda</a>
        <a href="#tentang" class="text-slate-300 hover:text-orange-400 transition-colors">Tentang & Mekanik</a>
        <a href="#layanan" class="text-slate-300 hover:text-orange-400 transition-colors">Layanan & Jasa</a>
        <a href="#katalog" class="text-slate-300 hover:text-orange-400 transition-colors">Katalog & Harga</a>
        <a href="#booking" class="text-slate-300 hover:text-orange-400 transition-colors">Booking Servis</a>
        <a href="#kontak" class="text-slate-300 hover:text-orange-400 transition-colors">Kontak</a>
      </nav>

      <!-- Action Buttons -->
      <div class="flex items-center gap-3">
        <!-- Tombol Keranjang / Daftar Belanja -->
        <button type="button" onclick="toggleCartDrawer()" class="relative p-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 transition-all flex items-center gap-2" aria-label="Keranjang Tanya Stok">
          <i class="fa-solid fa-cart-shopping text-orange-400"></i>
          <span class="hidden sm:inline text-xs font-semibold">Daftar Belanja</span>
          <span id="cart-badge" class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow-md">0</span>
        </button>

        <!-- Tombol Login Admin -->
        <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold text-xs shadow-lg shadow-orange-500/20 transition-all flex items-center gap-2" aria-label="Login Admin">
          <i class="fa-solid fa-right-to-bracket text-sm"></i>
          <span class="hidden sm:inline">Login Admin</span>
        </a>

        <!-- Mobile Menu Toggle -->
        <button type="button" id="mobile-menu-btn" onclick="toggleMobileMenu()" class="lg:hidden p-3 rounded-xl bg-slate-800 text-slate-200 hover:text-white border border-slate-700" aria-label="Buka Menu">
          <i class="fa-solid fa-bars text-lg"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Navigation Dropdown -->
  <div id="mobile-menu" class="hidden lg:hidden bg-slate-900 border-b border-slate-800 px-4 pt-2 pb-5 space-y-2">
    <a href="#beranda" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Beranda</a>
    <a href="#tentang" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Tentang & Tim Mekanik</a>
    <a href="#layanan" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Layanan & Jasa Pasang</a>
    <a href="#katalog" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Katalog Oli, Ban & Kampas</a>
    <a href="#booking" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Booking Servis</a>
    <a href="#kontak" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Lokasi & Kontak</a>
    <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl text-base font-bold text-orange-400 bg-orange-500/10 border border-orange-500/20 hover:bg-orange-500/20 transition-colors flex items-center gap-2">
      <i class="fa-solid fa-right-to-bracket"></i> Login Admin / Kasir
    </a>
  </div>
</header>