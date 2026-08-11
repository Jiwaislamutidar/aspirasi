<!DOCTYPE html>
<html class="dark scroll-smooth" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>e-Aspirasi | Portal Komando Pengaduan</title>
    
    <!-- Tailwind CSS & Fonts -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- Konfigurasi Tema Tailwind -->
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                "primary": "#55ea4d",
                "background": "#0e150b",
                "surface-container-lowest": "#081007",
                "surface-container-low": "#161e13",
                "surface-container": "#1a2217",
                "surface-container-highest": "#2f372b",
                "on-surface": "#dce6d4",
                "on-surface-variant": "#bccbb4",
                "outline-variant": "#3d4a39",
                "on-primary": "#003a03",
                "error": "#ffb4ab",
            },
            "fontFamily": {
                "inter": ["Inter", "sans-serif"]
            }
          }
        }
      }
    </script>
    
    <style>
        body { background-color: #0e150b; color: #dce6d4; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-nav { background: rgba(14, 21, 11, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(85, 234, 77, 0.1); }
        .glass-card { background: rgba(22, 30, 19, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(85, 234, 77, 0.15); transition: all 0.3s ease;}
        .glass-card:hover { border-color: rgba(85, 234, 77, 0.4); box-shadow: 0 0 20px rgba(85, 234, 77, 0.1); transform: translateY(-5px); }
        .glow-text { text-shadow: 0 0 20px rgba(85, 234, 77, 0.3); }
        
        .input-glow:focus { box-shadow: 0px 0px 15px rgba(85, 234, 77, 0.2); border-color: #55ea4d; outline: none; }
        
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #1a2217; border-radius: 8px;}
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #3d4a39; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #55ea4d; }
    </style>
</head>
<body class="flex flex-col min-h-screen relative">

    <!-- Efek Latar Belakang -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[500px] bg-primary/10 rounded-full blur-[150px] pointer-events-none -z-10"></div>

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
                <a href="#beranda" class="text-on-surface hover:text-primary font-medium transition-colors">Beranda</a>
                <a href="#tata-cara" class="text-on-surface hover:text-primary font-medium transition-colors">Tata Cara</a>
                <a href="#statistik" class="text-on-surface hover:text-primary font-medium transition-colors">Statistik</a>
            </nav>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}" class="text-on-surface hover:text-primary font-medium transition-colors hidden md:block">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-primary text-on-primary px-5 py-2.5 rounded-xl font-bold text-sm shadow-[0_0_15px_rgba(85,234,77,0.2)] hover:shadow-[0_0_25px_rgba(85,234,77,0.4)] active:scale-95 transition-all">Daftar Akun</a>
                @endguest

                @auth
                    <div class="hidden md:flex items-center gap-2 bg-surface-container-low border border-primary/30 px-4 py-2 rounded-xl text-primary">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                        <span class="font-bold text-sm">{{ Auth::user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                        @csrf
                        <button type="submit" class="bg-error/10 border border-error/30 text-error hover:bg-error hover:text-[#560005] px-4 py-2.5 rounded-xl font-bold text-sm flex items-center gap-2 transition-all active:scale-95" title="Keluar">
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
            

            <h1 class="text-4xl md:text-6xl font-extrabold text-on-surface mb-6 tracking-tight leading-tight max-w-4xl glow-text">
                Suarakan Aspirasimu,<br>
                <span class="text-primary">Wujudkan Perubahan.</span>
            </h1>
            
            <p class="text-lg md:text-xl text-on-surface-variant max-w-2xl mb-12">
                Portal resmi pelaporan dan pengaduan masyarakat. Aman, transparan, dan terintegrasi langsung dengan unit penindaklanjut.
            </p>

            <!-- TOMBOL BUAT LAPORAN -->
            @guest
                <a href="{{ route('login') }}" class="group relative inline-flex items-center justify-center gap-3 bg-primary hover:bg-[#4ce346] text-on-primary font-extrabold text-lg px-8 py-4 rounded-2xl shadow-[0_0_30px_rgba(85,234,77,0.3)] hover:shadow-[0_0_40px_rgba(85,234,77,0.5)] active:scale-[0.98] transition-all overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-white/20 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                    <span class="material-symbols-outlined text-[28px] relative z-10">edit_document</span>
                    <span class="relative z-10">Buat Laporan Sekarang</span>
                </a>
            @endguest

            @auth
                <button onclick="toggleModal('modalLaporan')" class="group relative inline-flex items-center justify-center gap-3 bg-primary hover:bg-[#4ce346] text-on-primary font-extrabold text-lg px-8 py-4 rounded-2xl shadow-[0_0_30px_rgba(85,234,77,0.3)] hover:shadow-[0_0_40px_rgba(85,234,77,0.5)] active:scale-[0.98] transition-all overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-white/20 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                    <span class="material-symbols-outlined text-[28px] relative z-10">edit_document</span>
                    <span class="relative z-10">Buat Laporan Sekarang</span>
                </button>
            @endauth

            <!-- FITUR INFO CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-24 w-full max-w-6xl">
                <div class="glass-card rounded-2xl p-6 text-left">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center border border-primary/20 mb-4"><span class="material-symbols-outlined text-primary">verified_user</span></div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">Aman & Rahasia</h3>
                    <p class="text-on-surface-variant text-sm">Identitas pelapor dilindungi dengan sistem enkripsi tingkat tinggi. Tersedia fitur laporan anonim.</p>
                </div>
                <div class="glass-card rounded-2xl p-6 text-left">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center border border-primary/20 mb-4"><span class="material-symbols-outlined text-primary">bolt</span></div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">Tindak Lanjut Cepat</h3>
                    <p class="text-on-surface-variant text-sm">Laporan langsung diteruskan ke instansi berwenang secara real-time tanpa birokrasi berbelit.</p>
                </div>
                <div class="glass-card rounded-2xl p-6 text-left">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center border border-primary/20 mb-4"><span class="material-symbols-outlined text-primary">monitoring</span></div>
                    <h3 class="text-xl font-bold text-on-surface mb-2">Transparan</h3>
                    <p class="text-on-surface-variant text-sm">Pantau status laporanmu mulai dari proses verifikasi hingga selesai ditindaklanjuti lewat dasbor.</p>
                </div>
            </div>
        </section>

        <!-- 2. TATA CARA SECTION -->
        <section id="tata-cara" class="py-20 px-4 w-full max-w-6xl mx-auto scroll-mt-24 border-t border-outline-variant/20 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-on-surface mb-4">Bagaimana Cara Melapor?</h2>
                <p class="text-on-surface-variant text-lg max-w-2xl mx-auto">Empat langkah mudah untuk menyalurkan aspirasi dan keluhan Anda agar segera ditindaklanjuti oleh pihak terkait.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Garis Penghubung (Hanya Desktop) -->
                <div class="hidden md:block absolute top-10 left-1/8 right-1/8 h-0.5 bg-outline-variant/30 -z-10 w-[75%] mx-auto"></div>

                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(85,234,77,0.15)]">
                        <span class="material-symbols-outlined text-primary text-3xl">login</span>
                    </div>
                    <h4 class="text-xl font-bold text-on-surface mb-2">1. Login / Daftar</h4>
                    <p class="text-sm text-on-surface-variant">Masuk menggunakan akun Anda. Jika belum punya, lakukan registrasi terlebih dahulu.</p>
                </div>
                
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(85,234,77,0.15)]">
                        <span class="material-symbols-outlined text-primary text-3xl">edit_document</span>
                    </div>
                    <h4 class="text-xl font-bold text-on-surface mb-2">2. Tulis Laporan</h4>
                    <p class="text-sm text-on-surface-variant">Isi form pengaduan dengan jelas. Sertakan foto bukti dan lokasi kejadian yang akurat.</p>
                </div>

                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(85,234,77,0.15)]">
                        <span class="material-symbols-outlined text-primary text-3xl">sync</span>
                    </div>
                    <h4 class="text-xl font-bold text-on-surface mb-2">3. Proses Verifikasi</h4>
                    <p class="text-sm text-on-surface-variant">Laporan Anda akan diverifikasi oleh admin dan diteruskan ke instansi yang berwenang.</p>
                </div>

                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-surface-container border-2 border-primary flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(85,234,77,0.15)]">
                        <span class="material-symbols-outlined text-primary text-3xl">check_circle</span>
                    </div>
                    <h4 class="text-xl font-bold text-on-surface mb-2">4. Tindak Lanjut</h4>
                    <p class="text-sm text-on-surface-variant">Instansi menindaklanjuti keluhan Anda. Pantau terus status tanggapannya dari dasbor.</p>
                </div>
            </div>
        </section>

        <!-- 3. STATISTIK SECTION -->
        <section id="statistik" class="py-20 px-4 w-full scroll-mt-24 bg-surface-container-low border-t border-b border-outline-variant/20 relative z-10">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-on-surface mb-4">Statistik Pengaduan</h2>
                    <p class="text-on-surface-variant text-lg">Transparansi data penyelesaian laporan dari masyarakat secara real-time.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                    <div class="glass-card rounded-3xl p-8">
                        <span class="material-symbols-outlined text-primary text-5xl mb-4">assignment</span>
                        <h5 class="text-5xl font-extrabold text-on-surface mb-2">1,204</h5>
                        <p class="text-on-surface-variant font-medium">Laporan Masuk</p>
                    </div>
                    <div class="glass-card rounded-3xl p-8">
                        <span class="material-symbols-outlined text-primary text-5xl mb-4">engineering</span>
                        <h5 class="text-5xl font-extrabold text-on-surface mb-2">385</h5>
                        <p class="text-on-surface-variant font-medium">Sedang Diproses</p>
                    </div>
                    <div class="glass-card rounded-3xl p-8 border-primary/40 shadow-[0_0_30px_rgba(85,234,77,0.1)]">
                        <span class="material-symbols-outlined text-primary text-5xl mb-4">task_alt</span>
                        <h5 class="text-5xl font-extrabold text-primary mb-2">819</h5>
                        <p class="text-on-surface-variant font-medium">Laporan Selesai</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-surface-container-lowest py-10 px-4 text-center mt-auto z-10 border-t border-outline-variant/30">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-2xl">policy</span>
                <span class="text-xl font-bold text-primary tracking-tight">e-Aspirasi</span>
            </div>
            <p class="text-on-surface-variant text-sm">&copy; {{ date('Y') }} Portal Komando Pengaduan Masyarakat. All rights reserved.</p>
            <div class="flex gap-4">
                <a href="#" class="text-on-surface-variant hover:text-primary transition-colors text-sm">Kebijakan Privasi</a>
                <a href="#" class="text-on-surface-variant hover:text-primary transition-colors text-sm">Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>

    <!-- MODAL FORM LAPORAN -->
    <div id="modalLaporan" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 sm:p-6 opacity-0 transition-opacity duration-300">
        <div class="relative w-full max-w-4xl bg-[#121212] border border-primary/20 shadow-[0px_0px_30px_rgba(85,234,77,0.15)] rounded-2xl flex flex-col max-h-[90vh] transform scale-95 transition-transform duration-300" id="modalContent">
            
            <!-- Header Modal -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/30 shrink-0">
                <div>
                    <h2 class="text-2xl font-bold text-on-surface tracking-tight">Tulis Laporan Baru</h2>
                    <p class="text-on-surface-variant text-sm mt-1">Sampaikan keluhan Anda secara jelas untuk penanganan yang presisi.</p>
                </div>
                <button onclick="toggleModal('modalLaporan')" type="button" class="text-on-surface-variant hover:text-error hover:bg-error/10 p-2 rounded-xl transition-all">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- FORM MEMBUNGKUS KONTEN DAN TOMBOL SUBMIT -->
            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-grow overflow-hidden">
                @csrf
                
                <!-- Body / Input Fields -->
                <div class="p-6 md:p-8 overflow-y-auto custom-scrollbar flex-grow space-y-6">
                    <div class="space-y-2">
                        <label for="judulLaporan" class="font-bold text-sm text-on-surface block transition-colors duration-300">Judul Laporan</label>
                        <input id="judulLaporan" name="judul" class="w-full bg-surface-container-low border border-outline-variant rounded-xl px-4 py-3 text-on-surface placeholder:text-outline input-glow transition-all duration-300 text-sm" placeholder="Contoh: Lampu Jalan Rusak di RW 04" type="text" required />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="kategoriLaporan" class="font-bold text-sm text-on-surface block transition-colors duration-300">Kategori Laporan</label>
                            <select id="kategoriLaporan" name="kategori" class="w-full bg-surface-container-low border border-outline-variant rounded-xl px-4 py-3 text-on-surface input-glow transition-all duration-300 text-sm appearance-none cursor-pointer" required>
                                <option disabled selected value="">Pilih Kategori</option>
                                <option value="infrastruktur">Infrastruktur</option>
                                <option value="kebersihan">Kebersihan</option>
                                <option value="pelayanan_publik">Pelayanan Publik</option>
                                <option value="keamanan">Keamanan</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label for="tanggalKejadian" class="font-bold text-sm text-on-surface block transition-colors duration-300">Tanggal Kejadian</label>
                            <input id="tanggalKejadian" name="tanggal_kejadian" class="w-full bg-surface-container-low border border-outline-variant rounded-xl px-4 py-3 text-on-surface input-glow transition-all duration-300 text-sm" type="date" required />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="lokasiKejadian" class="font-bold text-sm text-on-surface block transition-colors duration-300">Lokasi Kejadian</label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary text-[20px]">location_on</span>
                            <input id="lokasiKejadian" name="lokasi" class="w-full bg-surface-container-low border border-outline-variant rounded-xl pl-12 pr-4 py-3 text-on-surface placeholder:text-outline input-glow transition-all duration-300 text-sm" placeholder="Masukkan alamat lengkap atau titik koordinat" type="text" required />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="detailKejadian" class="font-bold text-sm text-on-surface block transition-colors duration-300">Detail Kejadian</label>
                        <textarea id="detailKejadian" name="detail" class="w-full bg-surface-container-low border border-outline-variant rounded-xl px-4 py-3 text-on-surface placeholder:text-outline input-glow transition-all duration-300 text-sm resize-none" placeholder="Ceritakan kronologi kejadian secara mendalam..." rows="4" required></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold text-sm text-on-surface block">Lampiran Bukti</label>
                        <div class="relative flex flex-col items-center justify-center border-2 border-dashed border-primary/30 rounded-2xl bg-surface-container-lowest py-8 px-6 hover:bg-surface-container-low hover:border-primary transition-all duration-300 cursor-pointer group">
                            <input id="lampiranBukti" name="bukti" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full z-10" type="file" />
                            <span class="material-symbols-outlined text-4xl text-primary mb-2 group-hover:scale-110 transition-transform">photo_camera</span>
                            <p class="font-bold text-sm text-on-surface" id="fileNameText">Unggah Foto Bukti</p>
                            <p class="text-on-surface-variant text-xs mt-1">Format: JPG, PNG (Maks 5MB)</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-surface-container rounded-xl border border-outline-variant/30">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">visibility_off</span>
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
                <div class="px-6 py-4 border-t border-outline-variant/30 flex flex-col sm:flex-row justify-end gap-3 shrink-0 bg-[#121212]">
                    <button onclick="toggleModal('modalLaporan')" type="button" class="px-6 py-2.5 border border-outline-variant rounded-xl font-bold text-sm text-on-surface hover:bg-surface-container hover:text-primary transition-all duration-200 order-2 sm:order-1">
                        Batal
                    </button>
                    <button type="submit" class="bg-primary text-on-primary font-bold text-sm px-6 py-2.5 rounded-xl flex items-center justify-center gap-2 hover:brightness-110 hover:shadow-[0px_0px_15px_rgba(85,234,77,0.4)] active:scale-95 transition-all duration-200 order-1 sm:order-2">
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