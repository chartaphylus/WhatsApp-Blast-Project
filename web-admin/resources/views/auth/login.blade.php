<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WA API Gateway</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Segoe UI', 'Inter', 'sans-serif'],
                    },
                    colors: {
                        metro: {
                            cyan: '#00aba9',
                            blue: '#2d89ef',
                            emerald: '#00a300',
                            orange: '#e3a21a',
                            dark: '#1e1e1e'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #0f2027;
            background-image: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .animate-shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast-enter {
            animation: slideInRight 0.3s ease-out forwards;
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <!-- Toast Notification -->
    @if($errors->any())
    <div id="toast" class="toast-enter fixed top-5 right-5 z-50 bg-metro-red/90 backdrop-blur-md text-white px-6 py-4 shadow-2xl border border-white/20 rounded-xl flex items-center">
        <i class="fa fa-exclamation-triangle text-2xl mr-3"></i>
        <div>
            <h4 class="font-bold text-sm uppercase tracking-wider">Login Gagal</h4>
            <p class="text-sm opacity-90">{{ $errors->first() }}</p>
        </div>
        <button onclick="document.getElementById('toast').style.display='none'" class="ml-4 text-white/50 hover:text-white"><i class="fa fa-times"></i></button>
    </div>
    @endif

    <div class="flex flex-col md:flex-row w-full max-w-4xl shadow-2xl border border-white/20 rounded-2xl overflow-hidden {{ $errors->any() ? 'animate-shake' : '' }}">
        
        <!-- Info Section (Metro Glass) -->
        <div class="hidden md:flex flex-col justify-center bg-metro-cyan/80 backdrop-blur-md p-10 w-1/2 relative overflow-hidden">
            <i class="fa fa-server absolute -right-10 -bottom-10 text-[200px] text-white/10"></i>
            <div class="relative z-10">
                <h2 class="text-4xl font-bold tracking-widest text-white mb-2 uppercase">WA HUB</h2>
                <p class="text-white/80 text-lg mb-8 font-light tracking-wide">Multi-Device API Gateway</p>
                
                <div class="bg-black/20 p-5 border-l-4 border-white mb-6 rounded-r-lg">
                    <h6 class="font-bold text-white uppercase tracking-wider text-sm mb-3"><i class="fa fa-info-circle mr-2"></i> Sistem Penyalur Pesan</h6>
                    <p class="text-sm text-white/80 leading-relaxed">Sistem ini bertugas sebagai Pusat Kontrol (Hub) yang akan menerima semua pesan WhatsApp masuk dan mendistribusikannya ke berbagai URL Webhook milik klien Anda secara seketika (real-time).</p>
                </div>
                
                <div class="pt-4 border-t border-white/20">
                    <span class="text-xs text-white/60 uppercase tracking-widest"><i class="fa fa-shield-alt mr-2"></i> Akses Terbatas Administrator</span>
                </div>
            </div>
        </div>

        <!-- Login Form Section -->
        <div class="bg-black/60 backdrop-blur-md p-10 w-full md:w-1/2 flex flex-col justify-center">
            
            <div class="md:hidden text-center mb-8">
                <h2 class="text-3xl font-bold tracking-widest text-metro-cyan uppercase">WA HUB</h2>
                <p class="text-white/50 text-sm tracking-wide">API Gateway</p>
            </div>

            <h3 class="text-2xl font-semibold text-white mb-1">Selamat Datang</h3>
            <p class="text-white/50 text-sm mb-8">Autentikasi diperlukan untuk mengakses panel.</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-2">Email Admin</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-white/40">
                            <i class="fa fa-envelope"></i>
                        </span>
                        <input type="email" name="email" class="w-full bg-black/40 border border-white/10 rounded-lg text-white pl-10 pr-4 py-3 focus:outline-none focus:border-metro-cyan transition-colors" placeholder="admin@kampus.com" required autofocus>
                    </div>
                </div>
                
                <div class="mb-8">
                    <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-2">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-white/40">
                            <i class="fa fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="w-full bg-black/40 border border-white/10 rounded-lg text-white pl-10 pr-4 py-3 focus:outline-none focus:border-metro-cyan transition-colors" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-metro-cyan/80 hover:bg-metro-cyan text-white py-3 rounded-lg font-bold uppercase tracking-widest transition-colors border border-metro-cyan shadow-lg">
                    Masuk <i class="fa fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>

    </div>

    <script>
        // Auto-hide toast after 5 seconds
        if (document.getElementById('toast')) {
            setTimeout(() => {
                document.getElementById('toast').style.opacity = '0';
                document.getElementById('toast').style.transition = 'opacity 0.5s ease';
                setTimeout(() => document.getElementById('toast').style.display = 'none', 500);
            }, 5000);
        }
    </script>
</body>
</html>
