<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\WebhookClient;

class WebhookController extends Controller
{
    /**
     * Helper untuk menembak API Node.js guna membalas pesan.
     */
    public function sendWA($sessionId, $target, $message)
    {
        // Secara default mengarah ke Node.js wa-engine di port 3000
        $url = env('WA_ENGINE_URL', 'http://127.0.0.1:3000/api/send');
        try {
            Http::post($url, [
                'session_id' => $sessionId,
                'target' => $target,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            \Log::error('Gagal menghubungi WA Engine: ' . $e->getMessage());
        }
    }

    public function handle(Request $request)
    {
        $sessionId = $request->input('session_id'); // ID Session Penerima
        $sender = $request->input('sender');
        $message = trim($request->input('message'));
        $name = $request->input('name', 'User');
        
        // Ambil semua webhook eksternal yang aktif
        $clients = WebhookClient::where('is_active', true)->get();

        if ($clients->isEmpty()) {
            return response()->json(['status' => 'ignored', 'reason' => 'No active webhook clients']);
        }

        // Siapkan payload untuk diteruskan ke klien eksternal
        $payload = [
            'session_id' => $sessionId,
            'sender' => $sender,
            'message' => $message,
            'name' => $name,
            'timestamp' => now()->toDateTimeString()
        ];

        // Tembak ke semua klien secara paralel (jika ada lebih dari 1) atau berurutan
        foreach ($clients as $client) {
            try {
                // Tembak Webhook Klien
                $response = Http::timeout(10)->post($client->url, $payload);
                
                if ($response->successful()) {
                    $json = $response->json();
                    
                    // Cek jika klien membalas dengan format {"reply": "Halo..."}
                    if (isset($json['reply']) && !empty($json['reply'])) {
                        // Klien bisa memaksa membalas pakai session_id tertentu jika mereka mengirim json {"session_id": "...", "reply": "..."}
                        // Tapi secara default kita gunakan session_id asli (Bot nomor A yang menerima = Bot nomor A yang membalas)
                        $targetSession = $json['session_id'] ?? $sessionId;
                        $this->sendWA($targetSession, $sender, $json['reply']);
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Gagal menembak Webhook Client ({$client->name}): " . $e->getMessage());
            }
        }

        return response()->json(['status' => 'success', 'broadcasted' => $clients->count()]);
    }
}
