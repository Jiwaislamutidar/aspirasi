<!DOCTYPE html>
<html class="dark scroll-smooth" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>e-Aspirasi | Portal Komando Pengaduan</title>
    
    <!-- Tailwind CSS & Fonts -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- Konfigurasi Tema Tailwind -->
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                "primary": "#4CAF50",
                "background": "#0a0f08",
                "surface-container-lowest": "#0f1410",
                "surface-container-low": "#151c12",
                "surface-container": "#1a2117",
                "surface-container-highest": "#2a3220",
                "on-surface": "#e8f0e4",
                "on-surface-variant": "#c5d4bb",
                "outline-variant": "#3f4d38",
                "on-primary": "#003a03",
                "error": "#ffb4ab",
            },
            "fontFamily": {
                "poppins": ["Poppins", "sans-serif"]
            }
          }
        }
      }
    </script>
    
    <style>
        body { background-color: #0a0f08; color: #e8f0e4; font-family: 'Poppins', sans-serif; overflow-x: hidden; font-weight: 400; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-nav { background: rgba(10, 15, 8, 0.85); backdrop-filter: blur(15px); border-bottom: 1px solid rgba(76, 175, 80, 0.08); }
        .glass-card { background: rgba(21, 28, 18, 0.5); backdrop-filter: blur(15px); border: 1px solid rgba(76, 175, 80, 0.12); transition: all 0.3s ease;}
        .glass-card:hover { border-color: rgba(76, 175, 80, 0.3); box-shadow: 0 0 25px rgba(76, 175, 80, 0.08); transform: translateY(-4px); }
        .glow-text { text-shadow: 0 0 30px rgba(76, 175, 80, 0.15); }
        
        .input-glow:focus { box-shadow: 0px 0px 12px rgba(76, 175, 80, 0.15); border-color: #4CAF50; outline: none; }
        
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #1a2117; border-radius: 8px;}
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #3f4d38; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #4CAF50; }

        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; font-weight: 700; letter-spacing: -0.02em; }
        p, span, div { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="flex flex-col min-h-screen relative">

    <!-- Efek Latar Belakang - Custom Gradient -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-5xl h-[600px] bg-gradient-to-b from-primary/8 to-primary/2 rounded-full blur-[120px] pointer-events-none -z-10"></div>
    <div class="absolute bottom-1/2 -right-1/4 w-96 h-96 bg-primary/5 rounded-full blur-[100px] pointer-events-none -z-10"></div>

    <!-- NAVBAR HEADER -->
    <header class="fixed top-0 w-full z-40 glass-nav shadow-[0_4px_30px_rgba(0,0,0,0.5)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center relative">
            
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-3xl">policy</span>
                <a href="#beranda" class="text-2xl font-bold text-primary tracking-tight hover:brightness-110">e-Aspirasi</a>
            </div>

            <!-- Navigasi Anchor (Tengah) -->
            <nav class="hidden md:flex absolute left-1/2 -translate-x-1/2 items-center gap-8">
                <a href="#beranda" class="text-on-surface hover:text-primary font-semibold transition-colors text-sm">Beranda</a>
                <a href="#tata-cara" class="text-on-surface hover:text-primary font-semibold transition-colors text-sm">Tata Cara</a>
                <a href="#statistik" class="text-on-surface hover:text-primary font-semibold transition-colors text-sm">Statistik</a>
            </nav>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}" class="text-on-surface hover:text-primary font-semibold transition-colors hidden md:block text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-primary text-on-primary px-5 py-2.5 rounded-lg font-semibold text-sm shadow-[0_4px_12px_rgba(76,175,80,0.2)] hover:shadow-[0_6px_16px_rgba(76,175,80,0.3)] active:scale-95 transition-all">Daftar</a>
                @endguest

                @auth
                    <div class="hidden md:flex items-center gap-2 bg-surface-container-low border border-primary/20 px-4 py-2 rounded-lg text-primary font-semibold text-sm">
                        <span class="material-symbols-outlined text-[18px]">person</span>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                        @csrf
                        <button type="submit" class="bg-error/10 border border-error/20 text-error hover:bg-error hover:text-[#560005] px-4 py-2.5 rounded-lg font-semibold text-sm flex items-center gap-2 transition-all active:scale-95" title="Keluar">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            <span class="hidden md:inline">Logout</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-grow w-full">
        <!-- 1. HERO SECTION (BERANDA) -->
        <section id="beranda" class="pt-40 pb-20 flex flex-col justify-center items-center text-center px-4 relative z-10 scroll-mt-24">
            
            <h1 class="text-5xl md:text-7xl font-black text-on-surface mb-6 tracking-tight leading-tight max-w-5xl glow-text" style="font-weight: 900; letter-spacing: -0.03em;">
                Suarakan<br>Aspirasimu
            </h1>
            <p class="text-xl md:text-2xl text-primary font-semibold mb-8 tracking-wide">Wujudkan Perubahan Bersama</p>
            
            <p class="text-base md:text-lg text-on-surface-variant max-w-2xl mb-12 leading-relaxed font-normal">
                Platform pengaduan publik yang transparan, aman, dan responsif. Laporan Anda akan ditindaklanjuti langsung oleh instansi terkait.
            </p>

            <!-- TOMBOL BUAT LAPORAN -->
            @guest
                <a href="{{ route('login') }}" class="group relative inline-flex items-center justify-center gap-2 bg-primary hover:bg-[#45a049] text-on-primary font-bold text-base px-8 py-4 rounded-xl shadow-[0_8px_24px_rgba(76,175,80,0.2)] hover:shadow-[0_12px_32px_rgba(76,175,80,0.3)] active:scale-[0.98] transition-all overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-white/10 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                    <span class="material-symbols-outlined text-[24px] relative z-10">edit_document</span>
                    <span class="relative z-10">Buat Laporan</span>
                </a>
            @endguest

            @auth
                <button onclick="toggleModal('modalLaporan')" class="group relative inline-flex items-center justify-center gap-2 bg-primary hover:bg-[#45a049] text-on-primary font-bold text-base px-8 py-4 rounded-xl shadow-[0_8px_24px_rgba(76,175,80,0.2)] hover:shadow-[0_12px_32px_rgba(76,175,80,0.3)] active:scale-[0.98] transition-all overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-white/10 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                    <span class="material-symbols-outlined text-[24px] relative z-10">edit_document</span>
                    <span class="relative z-10">Buat Laporan</span>
                </button>
            @endauth

            <!-- FITUR INFO CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-20 w-full max-w-6xl">
                <div class="glass-card rounded-2xl p-8 text-left group">
                    <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center border border-primary/20 mb-5 group-hover:bg-primary/15 transition-colors"><span class="material-symbols-outlined text-primary text-2xl">verified_user</span></div>
                    <h3 class="text-lg font-bold text-on-surface mb-3">Aman & Terlindungi</h3>
                    <p class="text-on-surface-variant text-sm leading-relaxed">Identitas Anda dilindungi dengan enkripsi tingkat tinggi. Opsi laporan anonim tersedia.</p>
                </div>
                <div class="glass-card rounded-2xl p-8 text-left group">
                    <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center border border-primary/20 mb-5 group-hover:bg-primary/15 transition-colors"><span class="material-symbols-outlined text-primary text-2xl">bolt</span></div>
                    <h3 class="text-lg font-bold text-on-surface mb-3">Tanggapan Cepat</h3>
                    <p class="text-on-surface-variant text-sm leading-relaxed">Laporan langsung ditransmisikan ke instansi terkait dalam sistem real-time.</p>
                </div>
                <div class="glass-card rounded-2xl p-8 text-left group">
                    <div class="w-14 h-14 rounded-lg bg-primary/10 flex items-center justify-center border border-primary/20 mb-5 group-hover:bg-primary/15 transition-colors"><span class="material-symbols-outlined text-primary text-2xl">monitoring</span></div>
                    <h3 class="text-lg font-bold text-on-surface mb-3">Transparan & Terbuka</h3>
                    <p class="text-on-surface-variant text-sm leading-relaxed">Pantau progress laporan Anda dari proses verifikasi hingga penyelesaian.</p>
                </div>
            </div>
        </section>

        <!-- 2. TATA CARA SECTION -->
        <section id="tata-cara" class="py-24 px-4 w-full max-w-6xl mx-auto scroll-mt-24 border-t border-outline-variant/10 relative z-10">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-black text-on-surface mb-5">Cara Mudah Melapor</h2>
                <p class="text-on-surface-variant text-lg max-w-2xl mx-auto font-normal">Hanya empat langkah sederhana untuk menyampaikan aspirasi Anda kepada instansi terkait.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Garis Penghubung (Hanya Desktop) -->
                <div class="hidden md:block absolute top-12 left-[5%] right-[5%] h-0.5 bg-gradient-to-r from-primary/20 via-primary/10 to-primary/20 -z-10"></div>

                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(76,175,80,0.1)] font-bold text-2xl text-primary">1</div>
                    <h4 class="text-lg font-bold text-on-surface mb-2">Daftar Akun</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed">Buat akun baru atau masuk dengan akun yang sudah ada.</p>
                </div>
                
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(76,175,80,0.1)] font-bold text-2xl text-primary">2</div>
                    <h4 class="text-lg font-bold text-on-surface mb-2">Tulis Laporan</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed">Isi form dengan detail lengkap dan sertakan bukti foto.</p>
                </div>

                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(76,175,80,0.1)] font-bold text-2xl text-primary">3</div>
                    <h4 class="text-lg font-bold text-on-surface mb-2">Verifikasi Admin</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed">Admin akan memverifikasi laporan dalam 1-3 hari kerja.</p>
                </div>

                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(76,175,80,0.1)] font-bold text-2xl text-primary">4</div>
                    <h4 class="text-lg font-bold text-on-surface mb-2">Pantau Progress</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed">Ikuti perkembangan laporan melalui dasbor Anda.</p>
                </div>
            </div>
        </section>

        <!-- 3. STATISTIK SECTION -->
        <section id="statistik" class="py-24 px-4 w-full scroll-mt-24 bg-surface-container-low/40 border-t border-b border-outline-variant/10 relative z-10">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-20">
                    <h2 class="text-4xl md:text-5xl font-black text-on-surface mb-5">Statistik Real-Time</h2>
                    <p class="text-on-surface-variant text-lg font-normal">Data transparansi penyelesaian laporan masyarakat secara real-time.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <div class="glass-card rounded-2xl p-10">
                        <span class="material-symbols-outlined text-primary text-5xl mb-4">assignment</span>
                        <h5 class="text-5xl font-black text-on-surface mb-2">1,204</h5>
                        <p class="text-on-surface-variant font-semibold text-base">Laporan Masuk</p>
                    </div>
                    <div class="glass-card rounded-2xl p-10">
                        <span class="material-symbols-outlined text-primary text-5xl mb-4">hourglass_empty</span>
                        <h5 class="text-5xl font-black text-on-surface mb-2">385</h5>
                        <p class="text-on-surface-variant font-semibold text-base">Sedang Diproses</p>
                    </div>
                    <div class="glass-card rounded-2xl p-10 border-primary/30 shadow-[0_0_30px_rgba(76,175,80,0.08)]">
                        <span class="material-symbols-outlined text-primary text-5xl mb-4">check_circle</span>
                        <h5 class="text-5xl font-black text-primary mb-2">819</h5>
                        <p class="text-on-surface-variant font-semibold text-base">Selesai</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-surface-container-lowest py-12 px-4 text-center mt-auto z-10 border-t border-outline-variant/20">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-2xl">policy</span>
                <span class="text-xl font-black text-primary tracking-tight">e-Aspirasi</span>
            </div>
            <p class="text-on-surface-variant text-sm font-normal">&copy; {{ date('Y') }} Portal Komando Pengaduan Masyarakat. Semua hak dilindungi.</p>
            <div class="flex gap-6">
                <a href="#" class="text-on-surface-variant hover:text-primary transition-colors text-sm font-medium">Privasi</a>
                <a href="#" class="text-on-surface-variant hover:text-primary transition-colors text-sm font-medium">Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>

    <!-- MODAL FORM LAPORAN -->
    <div id="modalLaporan" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 sm:p-6 opacity-0 transition-opacity duration-300">
        <div class="relative w-full max-w-4xl bg-[#0a0f08] border border-primary/15 shadow-[0px_0px_40px_rgba(76,175,80,0.1)] rounded-2xl flex flex-col max-h-[90vh] transform scale-95 transition-transform duration-300" id="modalContent">
            
            <!-- Header Modal -->
            <div class="flex items-center justify-between px-8 py-6 border-b border-outline-variant/20 shrink-0">
                <div>
                    <h2 class="text-2xl font-black text-on-surface tracking-tight">Buat Laporan Baru</h2>
                    <p class="text-on-surface-variant text-sm mt-2 font-normal">Sampaikan keluhan Anda dengan detail untuk penanganan yang presisi.</p>
                </div>
                <button onclick="toggleModal('modalLaporan')" type="button" class="text-on-surface-variant hover:text-error hover:bg-error/10 p-2 rounded-xl transition-all">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- FORM MEMBUNGKUS KONTEN DAN TOMBOL SUBMIT -->
            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-grow overflow-hidden">
                @csrf
                
                <!-- Body / Input Fields -->
                <div class="p-8 overflow-y-auto custom-scrollbar flex-grow space-y-6">
                    <div class="space-y-2">
                        <label for="judulLaporan" class="font-bold text-sm text-on-surface block">Judul Laporan</label>
                        <input id="judulLaporan" name="judul" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-on-surface placeholder:text-outline input-glow transition-all duration-300 text-sm" placeholder="Contoh: Jalan Berlubang di RW 04" type="text" required />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="kategoriLaporan" class="font-bold text-sm text-on-surface block">Kategori Laporan</label>
                            <select id="kategoriLaporan" name="kategori" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-on-surface input-glow transition-all duration-300 text-sm appearance-none cursor-pointer" required>
                                <option disabled selected value="">Pilih Kategori</option>
                                <option value="infrastruktur">Infrastruktur</option>
                                <option value="kebersihan">Kebersihan</option>
                                <option value="pelayanan_publik">Pelayanan Publik</option>
                                <option value="keamanan">Keamanan</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label for="tanggalKejadian" class="font-bold text-sm text-on-surface block">Tanggal Kejadian</label>
                            <input id="tanggalKejadian" name="tanggal_kejadian" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-on-surface input-glow transition-all duration-300 text-sm" type="date" required />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="lokasiKejadian" class="font-bold text-sm text-on-surface block">Lokasi Kejadian</label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-[20px]">location_on</span>
                            <input id="lokasiKejadian" name="lokasi" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl pl-12 pr-4 py-3 text-on-surface placeholder:text-outline input-glow transition-all duration-300 text-sm" placeholder="Masukkan alamat lengkap atau koordinat" type="text" required />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="detailKejadian" class="font-bold text-sm text-on-surface block">Detail Kejadian</label>
                        <textarea id="detailKejadian" name="detail" class="w-full bg-surface-container-low border border-outline-variant/30 rounded-xl px-4 py-3 text-on-surface placeholder:text-outline input-glow transition-all duration-300 text-sm resize-none" placeholder="Ceritakan kronologi kejadian secara lengkap..." rows="4" required></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold text-sm text-on-surface block">Lampiran Bukti</label>
                        <div class="relative flex flex-col items-center justify-center border-2 border-dashed border-primary/25 rounded-xl bg-surface-container-lowest py-8 px-6 hover:bg-surface-container-low hover:border-primary/40 transition-all duration-300 cursor-pointer group">
                            <input id="lampiranBukti" name="bukti" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full z-10" type="file" />
                            <span class="material-symbols-outlined text-4xl text-primary mb-2 group-hover:scale-110 transition-transform">photo_camera</span>
                            <p class="font-bold text-sm text-on-surface" id="fileNameText">Unggah Foto Bukti</p>
                            <p class="text-on-surface-variant text-xs mt-1">JPG, PNG (Maksimal 5MB)</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-surface-container-low/50 rounded-xl border border-outline-variant/20">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary text-[22px]">visibility_off</span>
                            <div>
                                <p class="font-bold text-sm text-on-surface">Kirim sebagai Anonim</p>
                                <p class="text-xs text-on-surface-variant mt-0.5">Identitas Anda tidak akan ditampilkan ke publik.</p>
                            </div>
                        </div>
                        <label for="toggleAnonim" class="relative inline-flex items-center cursor-pointer">
                            <input id="toggleAnonim" name="is_anonim" class="sr-only peer" type="checkbox" value="1" />
                            <div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-on-surface-variant after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                </div>

                <!-- Footer Modal (Berisi Tombol Aksi di Dalam Form) -->
                <div class="px-8 py-5 border-t border-outline-variant/20 flex flex-col sm:flex-row justify-end gap-3 shrink-0 bg-[#0a0f08]">
                    <button onclick="toggleModal('modalLaporan')" type="button" class="px-6 py-2.5 border border-outline-variant/30 rounded-lg font-semibold text-sm text-on-surface hover:bg-surface-container/50 hover:text-primary transition-all duration-200 order-2 sm:order-1">
                        Batal
                    </button>
                    <button type="submit" class="bg-primary text-on-primary font-bold text-sm px-6 py-2.5 rounded-lg flex items-center justify-center gap-2 hover:bg-[#45a049] hover:shadow-[0px_0px_20px_rgba(76,175,80,0.3)] active:scale-95 transition-all duration-200 order-1 sm:order-2">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <style> @keyframes shimmer { 100% { transform: translateX(100%); } } </style>
    <script>
        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            const content = document.getElementById('modalContent');
            
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    content.classList.remove('scale-95');
                }, 10);
            } else {
                modal.classList.add('opacity-0');
                content.classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('input:not([type="file"]):not([type="checkbox"]), select, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    const container = input.closest('.space-y-2');
                    if (container) {
                        const label = container.querySelector('label');
                        if (label) label.classList.add('text-primary');
                    }
                });
                input.addEventListener('blur', () => {
                    const container = input.closest('.space-y-2');
                    if (container) {
                        const label = container.querySelector('label');
                        if (label) label.classList.remove('text-primary');
                    }
                });
            });

            const fileInput = document.getElementById('lampiranBukti');
            if(fileInput) {
                fileInput.addEventListener('change', (e) => {
                    const dropzone = fileInput.parentElement;
                    const fileNameText = document.getElementById('fileNameText');
                    
                    if (e.target.files.length > 0) {
                        const fileName = Array.from(e.target.files).map(f => f.name).join(', ');
                        fileNameText.textContent = fileName.length > 25 ? fileName.substring(0, 25) + '...' : fileName;
                        dropzone.classList.add('bg-primary/10', 'border-primary');
                    } else {
                        fileNameText.textContent = 'Unggah Foto Bukti';
                        dropzone.classList.remove('bg-primary/10', 'border-primary');
                    }
                });
            }
        });
    </script>
</body>
</html>