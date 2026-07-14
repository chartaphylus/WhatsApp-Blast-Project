@extends('layouts.admin')

@section('title', 'Manajemen Perangkat WA (Multi-Device)')

@section('content')
<!-- Main Container -->
<div class="bg-black/40 backdrop-blur-md border border-white/10 shadow-xl rounded-2xl overflow-hidden">
    <div class="p-5 border-b border-white/10 flex flex-col md:flex-row justify-between items-center bg-black/20">
        <h3 class="text-lg font-medium text-white tracking-wide"><i class="fa fa-mobile-alt text-metro-blue mr-2"></i> Daftar Perangkat & Nomor Terhubung</h3>
        <button onclick="openModal('addDeviceModal')" class="mt-3 md:mt-0 px-4 py-2 bg-metro-blue/80 hover:bg-metro-blue text-white text-sm font-bold uppercase tracking-wider transition-colors border border-white/20 rounded-lg shadow-lg">
            <i class="fa fa-plus mr-2"></i> Tambah Perangkat
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black/40 text-white/60 uppercase text-xs tracking-wider">
                    <th class="p-4 font-bold border-b border-white/10">Nama Perangkat</th>
                    <th class="p-4 font-bold border-b border-white/10">ID Sesi</th>
                    <th class="p-4 font-bold border-b border-white/10">Nomor WA Tertaut</th>
                    <th class="p-4 font-bold border-b border-white/10">Status Koneksi</th>
                    <th class="p-4 font-bold border-b border-white/10 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-white/90">
                @forelse($devices as $d)
                <tr class="hover:bg-white/5 border-b border-white/5 transition-colors">
                    <td class="p-4 font-medium text-lg">{{ $d->name }}</td>
                    <td class="p-4"><code class="bg-black/50 px-2 py-1 text-metro-cyan text-sm">{{ $d->session_id }}</code></td>
                    <td class="p-4 font-mono text-white/70">{{ $d->no_wa ?? '-' }}</td>
                    <td class="p-4">
                        @if($d->status == 'connected')
                            <span class="inline-flex items-center px-2 py-1 bg-metro-emerald/20 text-metro-emerald border border-metro-emerald/30 text-xs font-bold uppercase tracking-wider">
                                <i class="fa fa-check mr-1"></i> Terhubung
                            </span>
                        @elseif($d->status == 'initializing')
                            <span class="inline-flex items-center px-2 py-1 bg-metro-orange/20 text-metro-orange border border-metro-orange/30 text-xs font-bold uppercase tracking-wider">
                                <i class="fa fa-spinner fa-spin mr-1"></i> Membuka Browser...
                            </span>
                        @elseif($d->status == 'qr')
                            <span class="inline-flex items-center px-2 py-1 bg-metro-blue/20 text-metro-blue border border-metro-blue/30 text-xs font-bold uppercase tracking-wider">
                                <i class="fa fa-qrcode mr-1"></i> Menunggu Scan QR
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 bg-gray-500/20 text-gray-300 border border-gray-500/30 text-xs font-bold uppercase tracking-wider">
                                <i class="fa fa-power-off mr-1"></i> {{ ucfirst($d->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="inline-flex shadow-sm rounded-lg overflow-hidden">
                            @if($d->status == 'initializing' || $d->status == 'qr')
                            <button onclick="showQR('{{ $d->session_id }}')" class="px-3 py-1 bg-white/10 hover:bg-metro-blue text-white border border-white/20 border-r-0 transition-colors" title="Scan QR">
                                <i class="fa fa-qrcode mr-1"></i> Scan
                            </button>
                            @endif
                            <form action="{{ route('wa-devices.destroy', $d->id) }}" method="POST" class="inline" onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus perangkat ini? Semua sesi WA aktif pada nomor ini akan ter-logout.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-white/10 hover:bg-metro-red text-white border border-white/20 transition-colors" title="Hapus Perangkat">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-10 text-center text-white/50">
                        <i class="fa fa-mobile-alt text-6xl mb-4 opacity-30 block"></i>
                        <p class="text-lg">Belum ada perangkat WA yang terdaftar.</p>
                        <p class="text-sm mt-1">Sistem belum dapat mengirim pesan WhatsApp.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Perangkat -->
<div id="addDeviceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-metro-dark border border-white/20 shadow-2xl w-full max-w-lg rounded-2xl overflow-hidden">
        <form action="{{ route('wa-devices.store') }}" method="POST">
            @csrf
            <div class="p-5 border-b border-white/10 flex justify-between items-center bg-black/40">
                <h5 class="text-lg font-semibold text-white tracking-wide">Tambahkan Nomor Baru</h5>
                <button type="button" onclick="closeModal('addDeviceModal')" class="text-white/50 hover:text-white transition-colors"><i class="fa fa-times text-xl"></i></button>
            </div>
            <div class="p-6 bg-metro-dark">
                <div class="mb-2">
                    <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-2">Nama Identitas Perangkat</label>
                    <input type="text" name="name" class="w-full bg-black/50 border border-white/20 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-metro-blue transition-colors" placeholder="Cth: Bot Customer Service 1" required>
                </div>
                <div class="p-3 bg-metro-red/10 border-l-4 border-metro-red text-metro-red/80 text-sm mt-4 rounded-r-lg">
                    <strong>Peringatan:</strong> Membuka perangkat baru akan meluncurkan browser Chrome di latar belakang server. Pastikan RAM memadai!
                </div>
            </div>
            <div class="p-4 bg-black/40 border-t border-white/10 flex justify-end space-x-3">
                <button type="button" onclick="closeModal('addDeviceModal')" class="px-5 py-2 bg-white/10 hover:bg-white/20 text-white font-medium transition-colors border border-transparent rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-metro-blue/80 hover:bg-metro-blue text-white font-bold tracking-wider uppercase border border-metro-blue transition-colors rounded-lg shadow-lg">Mulai Sesi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal QR Code Polling -->
<div id="qrModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/80 backdrop-blur-md p-4">
    <div class="bg-metro-dark border border-white/20 shadow-2xl w-full max-w-sm text-center rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-white/10 bg-black/40">
            <h5 class="text-lg font-semibold text-white tracking-wide">Tautkan Perangkat</h5>
            <p class="text-white/50 text-xs mt-1">Buka WhatsApp > Perangkat Tertaut > Scan QR</p>
        </div>
        <div class="p-8 flex flex-col items-center justify-center min-h-[300px]" id="qr-container">
            <!-- Dynamic Content Injected Here -->
            <i class="fa fa-spinner fa-spin text-5xl text-metro-cyan mb-4"></i>
            <p class="text-white/70">Memuat QR Code...</p>
        </div>
        <div class="p-4 bg-black/40 border-t border-white/10">
            <button type="button" onclick="closeQRModal()" class="w-full px-5 py-2 bg-white/10 hover:bg-white/20 text-white font-bold tracking-wider uppercase transition-colors border border-transparent rounded-lg">Tutup & Refresh Status</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let pollInterval;

    function showQR(sessionId) {
        openModal('qrModal');
        
        const container = document.getElementById('qr-container');
        container.innerHTML = '<i class="fa fa-spinner fa-spin text-5xl text-metro-cyan mb-4"></i><p class="text-white/70">Menunggu respons WA Engine...</p>';
        
        pollInterval = setInterval(() => {
            fetch(`/wa-devices/${sessionId}/status`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'qr' && data.qr) {
                        const qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" + encodeURIComponent(data.qr);
                        container.innerHTML = `<div class="bg-white p-2 border-4 border-metro-cyan"><img src="${qrUrl}" alt="QR Code" class="w-48 h-48"></div><p class="text-metro-cyan font-bold mt-4 animate-pulse">QR Code Siap Di-scan!</p>`;
                    } else if (data.status === 'ready') {
                        container.innerHTML = '<i class="fa fa-check-circle text-6xl text-metro-emerald mb-4"></i><h5 class="text-metro-emerald font-bold text-xl uppercase tracking-widest">Berhasil!</h5>';
                        clearInterval(pollInterval);
                        setTimeout(() => window.location.reload(), 2000);
                    } else if (data.status === 'error' || data.status === 'not_found') {
                        container.innerHTML = '<i class="fa fa-exclamation-triangle text-6xl text-metro-red mb-4"></i><h5 class="text-metro-red font-bold text-xl uppercase tracking-widest">Sesi Terputus</h5>';
                        clearInterval(pollInterval);
                    }
                })
                .catch(err => console.error(err));
        }, 2000);
    }

    function closeQRModal() {
        clearInterval(pollInterval);
        closeModal('qrModal');
        window.location.reload();
    }
</script>
@endsection
