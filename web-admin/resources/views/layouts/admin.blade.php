<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Tailwind Config for Metro Style -->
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
                            purple: '#603cba',
                            pink: '#ff0097',
                            red: '#ee1111',
                            orange: '#e3a21a',
                            dark: '#1e1e1e',
                            darker: '#111111'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Dark Abstract Background for Glassmorphism pop */
        body {
            background-color: #0f2027;
            background-image: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
        }
        /* Custom Scrollbar for Metro look */
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: rgba(0,0,0,0.2); }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.4); }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast-enter {
            animation: slideInRight 0.3s ease-out forwards;
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col md:flex-row relative">

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed top-5 right-5 z-[200] flex flex-col gap-3">
        @if(session('success'))
            <div class="toast-enter bg-metro-emerald/90 backdrop-blur-md text-white px-6 py-4 shadow-2xl border border-white/20 rounded-xl flex items-center toast-message">
                <i class="fa fa-check-circle text-2xl mr-3"></i>
                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider">Berhasil</h4>
                    <p class="text-sm opacity-90">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.style.display='none'" class="ml-4 text-white/50 hover:text-white"><i class="fa fa-times"></i></button>
            </div>
        @endif
        
        @if($errors->any())
            <div class="toast-enter bg-metro-red/90 backdrop-blur-md text-white px-6 py-4 shadow-2xl border border-white/20 rounded-xl flex items-center toast-message">
                <i class="fa fa-exclamation-triangle text-2xl mr-3"></i>
                <div>
                    <h4 class="font-bold text-sm uppercase tracking-wider">Terjadi Kesalahan</h4>
                    <ul class="list-disc list-inside text-sm opacity-90">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button onclick="this.parentElement.style.display='none'" class="ml-4 text-white/50 hover:text-white"><i class="fa fa-times"></i></button>
            </div>
        @endif
    </div>

    <!-- Mobile Header -->
    <div class="md:hidden flex justify-between items-center p-4 bg-black/50 backdrop-blur-md">
        <h1 class="text-xl font-bold tracking-wider text-white">WA GATEWAY</h1>
        <button onclick="document.getElementById('sidebar').classList.toggle('hidden')" class="text-white hover:text-metro-cyan focus:outline-none">
            <i class="fa fa-bars text-2xl"></i>
        </button>
    </div>

    <!-- Sidebar -->
    <div id="sidebar" class="hidden md:flex flex-col w-full md:w-64 bg-black/60 backdrop-blur-md border-r border-white/10 shrink-0 min-h-screen">
        <div class="p-6 border-b border-white/10 text-center">
            <h1 class="text-2xl font-bold tracking-widest text-white mb-1 uppercase">WA Hub</h1>
            <p class="text-xs text-white/50">API Gateway Control</p>
        </div>
        
        <div class="flex-1 overflow-y-auto py-4">
            <div class="px-6 mb-2 text-xs font-bold text-white/40 uppercase tracking-widest">Utama</div>
            <div class="px-3">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-metro-cyan/80 text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors">
                    <i class="fa fa-tachometer-alt w-6 text-center"></i>
                    <span class="ml-3 font-medium">Dashboard Klien</span>
                </a>
            </div>
            
            <div class="px-6 mt-6 mb-2 text-xs font-bold text-white/40 uppercase tracking-widest">Manajemen Sesi</div>
            <div class="px-3 space-y-1">
                <a href="{{ route('wa-devices.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('wa-devices.*') ? 'bg-metro-blue/80 text-white shadow-lg' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors">
                    <i class="fa fa-mobile-alt w-6 text-center"></i>
                    <span class="ml-3 font-medium">Perangkat WA</span>
                </a>
                
                <a href="#" onclick="alert('Fitur Pengaturan Global akan datang!')" class="flex items-center px-4 py-3 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-colors">
                    <i class="fa fa-cogs w-6 text-center"></i>
                    <span class="ml-3 font-medium">Pengaturan</span>
                </a>
            </div>
        </div>
        
        <div class="p-4 border-t border-white/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-metro-red/80 hover:bg-metro-red text-white transition-colors rounded-lg shadow-lg">
                    <i class="fa fa-sign-out-alt mr-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <!-- Top Navbar -->
        <header class="hidden md:flex justify-between items-center p-6 bg-black/20 backdrop-blur-sm border-b border-white/5">
            <h2 class="text-xl font-semibold text-white">@yield('title')</h2>
            <div class="flex items-center space-x-4">
                <span class="text-white/70 text-sm"><i class="fa fa-user-circle mr-2"></i>Administrator</span>
            </div>
        </header>

        <!-- Dynamic Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-transparent p-6">
            @yield('content')
        </main>
    </div>

    <!-- Custom Confirm Modal -->
    <div id="confirmModal" class="fixed inset-0 z-[150] hidden items-center justify-center bg-black/80 backdrop-blur-md p-4">
        <div class="bg-metro-dark border border-white/20 shadow-2xl w-full max-w-sm rounded-2xl overflow-hidden text-center scale-95 transition-transform duration-200" id="confirmModalBox">
            <div class="p-8">
                <i class="fa fa-exclamation-circle text-6xl text-metro-orange mb-4"></i>
                <h5 class="text-xl font-bold text-white mb-2 uppercase tracking-widest">Konfirmasi Hapus</h5>
                <p id="confirmMessage" class="text-white/70 text-sm mb-8">Apakah Anda yakin ingin menghapus data ini?</p>
                <div class="flex justify-center space-x-3">
                    <button type="button" onclick="closeConfirmModal()" class="w-full px-5 py-2 bg-white/10 hover:bg-white/20 text-white font-medium transition-colors border border-transparent rounded-lg">Batal</button>
                    <button type="button" id="confirmBtn" class="w-full px-5 py-2 bg-metro-red/80 hover:bg-metro-red text-white font-bold tracking-wider uppercase border border-metro-red transition-colors rounded-lg shadow-lg">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
            document.body.style.overflow = 'hidden'; // Prevent background scroll
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        // Custom Confirm Logic
        let currentFormToSubmit = null;
        function confirmDelete(event, message) {
            event.preventDefault();
            currentFormToSubmit = event.target;
            document.getElementById('confirmMessage').innerText = message || 'Apakah Anda yakin ingin menghapus data ini?';
            openModal('confirmModal');
            setTimeout(() => document.getElementById('confirmModalBox').classList.replace('scale-95', 'scale-100'), 10);
        }
        function closeConfirmModal() {
            document.getElementById('confirmModalBox').classList.replace('scale-100', 'scale-95');
            setTimeout(() => {
                closeModal('confirmModal');
                currentFormToSubmit = null;
            }, 200);
        }
        document.getElementById('confirmBtn').addEventListener('click', function() {
            if(currentFormToSubmit) currentFormToSubmit.submit();
        });

        // Toast Auto-hide logic
        document.querySelectorAll('.toast-message').forEach(toast => {
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                toast.style.transition = 'all 0.5s ease';
                setTimeout(() => toast.style.display = 'none', 500);
            }, 5000);
        });
    </script>
    
    @yield('scripts')
</body>
</html>
