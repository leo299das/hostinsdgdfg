<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;

class DiscordWebhook
{
    public static function send(string $title, string $description): void
    {
        $url = Setting::getValue('discord_webhook_url');
        if (!$url) return;

        try {
            Http::timeout(4)->post($url, [
                'embeds' => [[
                    'title' => $title,
                    'description' => $description,
                    'color' => 13369344, // #cc0000
                    'timestamp' => now()->toIso8601String(),
                    'footer' => ['text' => 'Mine X Hosting'],
                ]],
            ]);
        } catch (\Throwable) {
            // Ignore webhook failures gracefully
        }
    }
}
