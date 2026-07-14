@extends('layouts.admin')

@section('title', 'Dashboard Hub (API Gateway)')

@section('content')
<!-- Metro Tiles -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-metro-cyan/80 backdrop-blur-md p-6 border border-white/20 shadow-lg relative overflow-hidden group hover:bg-metro-cyan transition-colors rounded-2xl">
        <i class="fa fa-server absolute -right-4 -bottom-4 text-9xl text-white/10 group-hover:scale-110 transition-transform"></i>
        <h6 class="text-white/80 uppercase tracking-widest text-sm font-bold mb-2">Total Klien Webhook</h6>
        <h1 class="text-6xl font-light text-white">{{ $webhooks->count() }}</h1>
    </div>
    
    <div class="{{ $nodeStatus ? 'bg-metro-emerald/80' : 'bg-metro-red/80' }} backdrop-blur-md p-6 border border-white/20 shadow-lg relative overflow-hidden group hover:{{ $nodeStatus ? 'bg-metro-emerald' : 'bg-metro-red' }} transition-colors rounded-2xl">
        <i class="fa fa-robot absolute -right-4 -bottom-4 text-9xl text-white/10 group-hover:scale-110 transition-transform"></i>
        <h6 class="text-white/80 uppercase tracking-widest text-sm font-bold mb-2">Status WhatsApp Engine</h6>
        <div class="flex items-center mt-2">
            @if($nodeStatus)
                <i class="fa fa-circle-check text-4xl mr-4 text-white"></i>
                <div>
                    <h2 class="text-2xl font-bold text-white mb-0">Aktif Berjalan</h2>
                    <p class="text-white/70 text-sm">Terhubung ke WA Engine</p>
                </div>
            @else
                <i class="fa fa-times-circle text-4xl mr-4 text-white"></i>
                <div>
                    <h2 class="text-2xl font-bold text-white mb-0">Offline / Mati</h2>
                    <p class="text-white/70 text-sm">Silakan nyalakan node WhatsApp Engine</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Main Table Container -->
<div class="bg-black/40 backdrop-blur-md border border-white/10 shadow-xl rounded-2xl overflow-hidden">
    <div class="p-5 border-b border-white/10 flex flex-col md:flex-row justify-between items-center bg-black/20">
        <h3 class="text-lg font-medium text-white tracking-wide"><i class="fa fa-globe text-metro-cyan mr-2"></i> Klien Webhook Pihak Ketiga</h3>
        <button onclick="openModal('addWebhookModal')" class="mt-3 md:mt-0 px-4 py-2 bg-metro-blue/80 hover:bg-metro-blue text-white text-sm font-bold uppercase tracking-wider transition-colors border border-white/20 rounded-lg shadow-lg">
            <i class="fa fa-plus mr-2"></i> Daftarkan URL
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black/40 text-white/60 uppercase text-xs tracking-wider">
                    <th class="p-4 font-bold border-b border-white/10">Nama Sistem / Klien</th>
                    <th class="p-4 font-bold border-b border-white/10">URL Webhook (Endpoint)</th>
                    <th class="p-4 font-bold border-b border-white/10">Status Terusan</th>
                    <th class="p-4 font-bold border-b border-white/10 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-white/90">
                @forelse($webhooks as $w)
                <tr class="hover:bg-white/5 border-b border-white/5 transition-colors">
                    <td class="p-4 font-medium">{{ $w->name }}</td>
                    <td class="p-4">
                        <a href="{{ $w->url }}" target="_blank" class="text-metro-cyan hover:text-white transition-colors">{{ $w->url }}</a>
                    </td>
                    <td class="p-4">
                        @if($w->is_active)
                            <span class="inline-flex items-center px-2 py-1 bg-metro-emerald/20 text-metro-emerald border border-metro-emerald/30 text-xs font-bold uppercase tracking-wider">
                                <i class="fa fa-wifi mr-1"></i> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 bg-gray-500/20 text-gray-300 border border-gray-500/30 text-xs font-bold uppercase tracking-wider">
                                <i class="fa fa-power-off mr-1"></i> Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <div class="inline-flex shadow-sm rounded-lg overflow-hidden">
                            <button onclick="openModal('editWebhookModal{{ $w->id }}')" class="px-3 py-1 bg-white/10 hover:bg-metro-orange text-white border border-white/20 border-r-0 transition-colors" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>
                            <form action="{{ route('webhook-clients.destroy', $w->id) }}" method="POST" class="inline" onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus webhook klien ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-white/10 hover:bg-metro-red text-white border border-white/20 transition-colors" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-10 text-center text-white/50">
                        <i class="fa fa-satellite-dish text-6xl mb-4 opacity-30 block"></i>
                        <p class="text-lg">Belum ada Klien Webhook yang terdaftar.</p>
                        <p class="text-sm mt-1">Sistem ini belum meneruskan pesan ke website mana pun.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Webhook -->
<div id="addWebhookModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-metro-dark border border-white/20 shadow-2xl w-full max-w-lg rounded-2xl overflow-hidden">
        <form action="{{ route('webhook-clients.store') }}" method="POST">
            @csrf
            <div class="p-5 border-b border-white/10 flex justify-between items-center bg-black/40">
                <h5 class="text-lg font-semibold text-white tracking-wide">Daftarkan URL Webhook Baru</h5>
                <button type="button" onclick="closeModal('addWebhookModal')" class="text-white/50 hover:text-white transition-colors"><i class="fa fa-times text-xl"></i></button>
            </div>
            <div class="p-6 bg-metro-dark">
                <div class="mb-5">
                    <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-2">Nama Sistem Klien</label>
                    <input type="text" name="name" class="w-full bg-black/50 border border-white/20 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-metro-cyan transition-colors" placeholder="Cth: Server Akademik" required>
                </div>
                <div class="mb-5">
                    <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-2">URL Endpoint</label>
                    <input type="url" name="url" class="w-full bg-black/50 border border-white/20 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-metro-cyan transition-colors" placeholder="https://domain.com/api/wa-webhook" required>
                </div>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" class="form-checkbox h-5 w-5 text-metro-cyan bg-black border-white/20 focus:ring-0 focus:ring-offset-0" checked>
                    <span class="ml-3 text-white/80 font-medium">Langsung Aktifkan Forwarding</span>
                </label>
            </div>
            <div class="p-4 bg-black/40 border-t border-white/10 flex justify-end space-x-3">
                <button type="button" onclick="closeModal('addWebhookModal')" class="px-5 py-2 bg-white/10 hover:bg-white/20 text-white font-medium transition-colors border border-transparent rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-metro-cyan/80 hover:bg-metro-cyan text-white font-bold tracking-wider uppercase border border-metro-cyan transition-colors rounded-lg shadow-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modals for Edit Webhook -->
@foreach($webhooks as $w)
<div id="editWebhookModal{{ $w->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-metro-dark border border-white/20 shadow-2xl w-full max-w-lg rounded-2xl overflow-hidden">
        <form action="{{ route('webhook-clients.update', $w->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="p-5 border-b border-white/10 flex justify-between items-center bg-black/40">
                <h5 class="text-lg font-semibold text-white tracking-wide">Edit URL Webhook</h5>
                <button type="button" onclick="closeModal('editWebhookModal{{ $w->id }}')" class="text-white/50 hover:text-white transition-colors"><i class="fa fa-times text-xl"></i></button>
            </div>
            <div class="p-6 bg-metro-dark">
                <div class="mb-5">
                    <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-2">Nama Sistem Klien</label>
                    <input type="text" name="name" value="{{ $w->name }}" class="w-full bg-black/50 border border-white/20 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-metro-orange transition-colors" required>
                </div>
                <div class="mb-5">
                    <label class="block text-white/60 text-xs font-bold uppercase tracking-widest mb-2">URL Endpoint</label>
                    <input type="url" name="url" value="{{ $w->url }}" class="w-full bg-black/50 border border-white/20 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-metro-orange transition-colors" required>
                </div>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" class="form-checkbox h-5 w-5 text-metro-orange bg-black border-white/20 focus:ring-0 focus:ring-offset-0" {{ $w->is_active ? 'checked' : '' }}>
                    <span class="ml-3 text-white/80 font-medium">Aktifkan Forwarding Pesan</span>
                </label>
            </div>
            <div class="p-4 bg-black/40 border-t border-white/10 flex justify-end space-x-3">
                <button type="button" onclick="closeModal('editWebhookModal{{ $w->id }}')" class="px-5 py-2 bg-white/10 hover:bg-white/20 text-white font-medium transition-colors border border-transparent rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-metro-orange/80 hover:bg-metro-orange text-white font-bold tracking-wider uppercase border border-metro-orange transition-colors rounded-lg shadow-lg">Update</button>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection
