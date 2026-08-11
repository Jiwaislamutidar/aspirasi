<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Register | e-Aspirasi</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "primary": "#55ea4d",
                      "background": "#0e150b",
                      "surface-dim": "#0e150b",
                      "surface-container-low": "#161e13",
                      "on-primary": "#003a03",
                      "on-surface": "#dce6d4",
                      "on-surface-variant": "#bccbb4",
                      "outline-variant": "#3d4a39",
                      "error": "#ffb4ab",
              },
            },
          },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-card { background: rgba(18, 18, 18, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(85, 234, 77, 0.1); }
        .neon-glow { box-shadow: 0 0 15px rgba(85, 234, 77, 0.15); }
        .neon-glow-focus:focus-within { box-shadow: 0 0 12px rgba(85, 234, 77, 0.3); border-color: #55ea4d; }
        body { background-color: #0e150b; color: #dce6d4; overflow-x: hidden; font-family: 'Inter', sans-serif;}
    </style>
</head>
<body class="antialiased text-sm md:text-base">

<header class="fixed top-0 w-full z-50 bg-background/80 backdrop-blur-md shadow-[0_0_15px_rgba(85,234,77,0.1)] h-16 flex justify-between items-center px-4 md:px-8">
    <a href="{{ url('/') }}" class="text-2xl font-bold text-primary tracking-tight">e-Aspirasi</a>
</header>

<main class="min-h-screen pt-24 pb-16 flex items-center justify-center relative overflow-hidden">
    <div class="absolute top-1/4 -left-20 w-96 h-96 bg-primary/5 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-primary/10 rounded-full blur-[120px] pointer-events-none"></div>
    
    <div class="w-full max-w-xl px-4 z-10">
        <div class="glass-card rounded-xl p-8 neon-glow border border-primary/20">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-primary mb-2">Create Account</h1>
                <p class="text-on-surface-variant text-sm">Join the digital command center for citizen advocacy.</p>
            </div>

            <!-- Menampilkan Error Validasi (jika ada) -->
            @if ($errors->any())
                <div class="bg-error/20 border border-error/50 text-error px-4 py-3 rounded-lg text-sm mb-6">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="space-y-6" method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-on-surface ml-1">Nama Lengkap</label>
                    <div class="relative group neon-glow-focus rounded-lg transition-all border border-outline-variant/30 bg-surface-container-low">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant group-focus-within:text-primary transition-colors">person</span>
                        <input name="name" value="{{ old('name') }}" required class="w-full bg-transparent border-none focus:ring-0 py-3 pl-10 pr-4 text-on-surface placeholder:text-on-surface-variant/50 rounded-lg" placeholder="Masukkan nama sesuai KTP" type="text">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-on-surface ml-1">Email</label>
                        <div class="relative group neon-glow-focus rounded-lg transition-all border border-outline-variant/30 bg-surface-container-low">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant group-focus-within:text-primary transition-colors">mail</span>
                            <input name="email" value="{{ old('email') }}" required class="w-full bg-transparent border-none focus:ring-0 py-3 pl-10 pr-4 text-on-surface placeholder:text-on-surface-variant/50 rounded-lg" placeholder="nama@email.com" type="email">
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-on-surface ml-1">Nomor Telepon</label>
                        <div class="relative group neon-glow-focus rounded-lg transition-all border border-outline-variant/30 bg-surface-container-low">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant group-focus-within:text-primary transition-colors">call</span>
                            <input name="phone" value="{{ old('phone') }}" required class="w-full bg-transparent border-none focus:ring-0 py-3 pl-10 pr-4 text-on-surface placeholder:text-on-surface-variant/50 rounded-lg" placeholder="0812xxxx" type="tel">
                        </div>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-on-surface ml-1">Password</label>
                    <div class="relative group neon-glow-focus rounded-lg transition-all border border-outline-variant/30 bg-surface-container-low">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant group-focus-within:text-primary transition-colors">lock</span>
                        <input name="password" required class="w-full bg-transparent border-none focus:ring-0 py-3 pl-10 pr-12 text-on-surface placeholder:text-on-surface-variant/50 rounded-lg" placeholder="Minimal 8 karakter" type="password">
                        <button type="button" class="toggle-pass absolute right-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant hover:text-on-surface">visibility</button>
                    </div>
                </div>
                
                <div class="pt-4 space-y-4">
                    <button type="submit" class="w-full h-14 bg-primary text-on-primary font-bold rounded-xl flex items-center justify-center gap-2 shadow-[0_0_20px_rgba(85,234,77,0.3)] hover:brightness-110 active:scale-[0.98] transition-all">
                        <span>Daftar Sekarang</span>
                        <span class="material-symbols-outlined">rocket_launch</span>
                    </button>
                    <div class="text-center">
                        <p class="text-sm text-on-surface-variant">
                            Sudah punya akun? 
                            <a class="text-primary font-bold hover:underline ml-1" href="{{ route('login') }}">Login</a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    const togglePass = document.querySelector('.toggle-pass');
    const passInput = document.querySelector('input[type="password"]');
    if (togglePass && passInput) {
        togglePass.addEventListener('click', () => {
            const isPass = passInput.type === 'password';
            passInput.type = isPass ? 'text' : 'password';
            togglePass.textContent = isPass ? 'visibility_off' : 'visibility';
        });
    }
</script>

</body>
</html>