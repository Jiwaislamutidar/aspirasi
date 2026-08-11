<!DOCTYPE html>
<html class="dark" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Login | e-Aspirasi</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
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
                    "on-surface": "#dce6d4",
                    "on-surface-variant": "#bccbb4",
                    "outline-variant": "#3d4a39",
                    "on-primary": "#003a03",
                    "surface-dim": "#0e150b",
                    "error": "#ffb4ab",
                    "error-container": "#93000a",
            },
            "fontFamily": {
                    "label-sm": ["Inter"], "body-md": ["Inter"], "label-md": ["Inter"], "headline-md": ["Inter"], "headline-lg": ["Inter"]
            }
          }
        }
      }
    </script>
    <style>
        body { background-color: #0e150b; color: #dce6d4; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-card { background: rgba(18, 18, 18, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(85, 234, 77, 0.1); box-shadow: 0 0 40px rgba(0, 0, 0, 0.5); }
        .neon-glow:focus-within { box-shadow: 0 0 15px rgba(85, 234, 77, 0.2); border-color: #55ea4d; }
        .scanline { width: 100%; height: 2px; background: linear-gradient(to right, transparent, #55ea4d, transparent); position: absolute; opacity: 0.1; animation: scan 4s linear infinite; }
        @keyframes scan { 0% { top: 0%; } 100% { top: 100%; } }
    </style>
</head>
<body class="flex flex-col min-h-screen">

<header class="fixed top-0 w-full z-50 bg-background/80 backdrop-blur-md shadow-[0_0_15px_rgba(85,234,77,0.1)]">
    <div class="flex justify-between items-center px-4 md:px-8 h-16 w-full">
        <div class="flex items-center gap-2">
            <a href="{{ url('/') }}" class="font-headline-md text-2xl font-bold text-primary tracking-tight hover:brightness-110">e-Aspirasi</a>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('register') }}" class="text-primary font-medium hover:underline text-sm">Daftar Akun Baru</a>
        </div>
    </div>
</header>

<main class="flex-grow flex items-center justify-center pt-24 pb-16 px-4 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none opacity-20"></div>
    <div class="scanline"></div>
    
    <div class="w-full max-w-md z-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-surface-container-low border border-primary/20 mb-4 shadow-[0_0_20px_rgba(85,234,77,0.15)]">
                <span class="material-symbols-outlined text-primary text-[32px]" style="font-variation-settings: 'FILL' 1;">security</span>
            </div>
            <h1 class="text-3xl font-bold text-on-surface mb-2">Portal Komando</h1>
            <p class="text-on-surface-variant">Sistem Pengaduan Digital Masyarakat</p>
        </div>

        <div class="glass-card rounded-xl p-8 border-t-2 border-primary/30 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
                <span class="material-symbols-outlined text-primary text-9xl">fingerprint</span>
            </div>
            
            <!-- Alert Berhasil Register -->
            @if (session('success'))
                <div class="bg-primary/20 border border-primary text-primary px-4 py-3 rounded-lg text-sm mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Alert Gagal Login -->
            @if ($errors->any())
                <div class="bg-error-container/30 border border-error/50 text-error px-4 py-3 rounded-lg text-sm mb-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="space-y-6" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-on-surface ml-1" for="email">Email</label>
                    <div class="relative group neon-glow rounded-lg border border-outline-variant bg-surface-container-lowest transition-all duration-300">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant group-focus-within:text-primary transition-colors">mail</span>
                        <input class="w-full bg-transparent border-none text-on-surface placeholder:text-on-surface-variant/40 py-3 pl-10 pr-4 focus:ring-0" id="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email yang terdaftar" type="email">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label class="block text-sm font-medium text-on-surface" for="password">Kata Sandi</label>
                        <a class="text-xs text-primary hover:brightness-110 transition-all" href="#">Lupa Password?</a>
                    </div>
                    <div class="relative group neon-glow rounded-lg border border-outline-variant bg-surface-container-lowest transition-all duration-300">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant group-focus-within:text-primary transition-colors">lock</span>
                        <input class="w-full bg-transparent border-none text-on-surface placeholder:text-on-surface-variant/40 py-3 pl-10 pr-12 focus:ring-0" id="password" name="password" required placeholder="••••••••" type="password">
                        <button id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface" type="button">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 px-1">
                    <input class="w-4 h-4 rounded border-outline-variant bg-surface-container-low text-primary focus:ring-primary focus:ring-offset-background" id="remember" name="remember" type="checkbox">
                    <label class="text-sm text-on-surface-variant select-none" for="remember">Ingat perangkat ini</label>
                </div>
                
                <button class="w-full bg-primary hover:bg-[#4ce346] text-on-primary font-bold py-4 rounded-xl shadow-[0_4px_20px_rgba(85,234,77,0.3)] hover:shadow-[0_4px_25px_rgba(85,234,77,0.5)] active:scale-[0.98] transition-all flex items-center justify-center gap-2 group" type="submit">
                    Masuk
                    <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </button>
            </form>
            
            <div class="mt-8 pt-6 border-t border-outline-variant/30 text-center">
                <p class="text-on-surface-variant">
                    Belum punya akun? 
                    <a class="text-primary font-bold hover:underline underline-offset-4 ml-1" href="{{ route('register') }}">Daftar</a>
                </p>
            </div>
        </div>
        
    </div>
</main>

<script>
    const toggleBtn = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password');
    
    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleBtn.innerHTML = `<span class="material-symbols-outlined text-[20px]">${type === 'password' ? 'visibility' : 'visibility_off'}</span>`;
        });
    }
</script>
</body>
</html>