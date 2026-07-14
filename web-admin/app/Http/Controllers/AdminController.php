<?php

namespace App\Http\Controllers;

use App\Models\WebhookClient;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $webhooks = WebhookClient::all();
        
        $nodeStatus = false;
        try {
            // Ping WA Engine untuk cek apakah node.js hidup
            $res = \Illuminate\Support\Facades\Http::timeout(2)->get('http://127.0.0.1:3000/api/status');
            $nodeStatus = $res->successful();
        } catch (\Exception $e) {
            $nodeStatus = false;
        }

        return view('admin.dashboard', compact('webhooks', 'nodeStatus'));
    }

    public function sendWA(Request $request)
    {
        $target = $request->input('target_wa');
        $pesan = $request->input('pesan');

        // Cari perangkat pertama yang terhubung
        $device = \App\Models\WaDevice::where('status', 'connected')->first();
        
        if (!$device) {
            return back()->withErrors('Gagal mengirim pesan: Tidak ada perangkat WA yang terhubung.');
        }

        // Panggil helper internal
        $webhookCtrl = new WebhookController();
        $webhookCtrl->sendWA($device->session_id, $target, $pesan);

        return back()->with('success', 'Pesan sistem telah dikirim melalui perangkat ' . $device->name);
    }
}
