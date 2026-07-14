<?php

namespace App\Http\Controllers;

use App\Models\WebhookClient;
use Illuminate\Http\Request;

class WebhookClientController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url'
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        WebhookClient::create($validated);
        return redirect()->route('dashboard')->with('success', 'URL Webhook berhasil ditambahkan.');
    }

    public function update(Request $request, WebhookClient $webhookClient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url'
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        $webhookClient->update($validated);
        return redirect()->route('dashboard')->with('success', 'URL Webhook berhasil diperbarui.');
    }

    public function destroy(WebhookClient $webhookClient)
    {
        $webhookClient->delete();
        return redirect()->route('dashboard')->with('success', 'URL Webhook berhasil dihapus.');
    }
}
