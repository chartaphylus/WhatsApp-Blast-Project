<?php

namespace App\Http\Controllers;

use App\Models\WaDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WaDeviceController extends Controller
{
    private $nodeUrl = 'http://127.0.0.1:3000';

    public function index()
    {
        $devices = WaDevice::all();
        // Sync status from node.js
        foreach ($devices as $d) {
            try {
                $res = Http::timeout(5)->get($this->nodeUrl . '/api/sessions/' . $d->session_id . '/status');
                if ($res->successful()) {
                    $json = $res->json();
                    if ($json['status'] == 'not_found') {
                        $d->status = 'disconnected';
                    } elseif ($json['status'] == 'ready') {
                        $d->status = 'connected';
                        $d->no_wa = $json['phone'] ?? $d->no_wa;
                    } elseif ($json['status'] == 'error') {
                        $d->status = 'error';
                    }
                    $d->save();
                }
            } catch (\Exception $e) {
                $d->status = 'offline (node dead)';
                $d->save();
            }
        }
        return view('admin.devices', compact('devices'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        
        $sessionId = 'session_' . Str::random(8);

        // Tell Node.js to start session
        try {
            $res = Http::post($this->nodeUrl . '/api/sessions/start', [
                'session_id' => $sessionId
            ]);
            
            if ($res->successful()) {
                WaDevice::create([
                    'session_id' => $sessionId,
                    'name' => $request->name,
                    'status' => 'initializing'
                ]);
                return redirect()->route('wa-devices.index')->with('success', 'Perangkat berhasil ditambahkan. Silakan klik tombol Scan QR.');
            } else {
                return redirect()->route('wa-devices.index')->withErrors('Node.js menolak membuat sesi. Mungkin sudah limit.');
            }
        } catch (\Exception $e) {
            return redirect()->route('wa-devices.index')->withErrors('Gagal menghubungi Node.js Engine. Pastikan node index.js berjalan.');
        }
    }

    public function getStatus($sessionId)
    {
        try {
            $res = Http::timeout(10)->get($this->nodeUrl . '/api/sessions/' . $sessionId . '/status');
            return response()->json($res->json());
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function destroy(WaDevice $waDevice)
    {
        try {
            Http::delete($this->nodeUrl . '/api/sessions/' . $waDevice->session_id);
        } catch (\Exception $e) {
            // Ignore error if node is dead
        }
        $waDevice->delete();
        return redirect()->route('wa-devices.index')->with('success', 'Perangkat berhasil dihapus.');
    }
}
