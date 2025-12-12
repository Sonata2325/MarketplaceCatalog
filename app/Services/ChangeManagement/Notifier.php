<?php

namespace App\Services\ChangeManagement;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Notifier
{
    /**
     * Send notification to team via Slack webhook (if configured) and log file.
     *
     * @param array $payload Summary/impact payload
     * @return void
     */
    public function notify(array $payload): void
    {
        $text = $this->formatText($payload);

        // Log always
        Log::info('[ChangeManagement] ' . $text);

        $webhook = config('change_management.slack_webhook');
        if ($webhook) {
            try {
                Http::post($webhook, [
                    'text' => $text,
                ]);
            } catch (\Throwable $e) {
                Log::warning('[ChangeManagement] Slack webhook gagal: ' . $e->getMessage());
            }
        }
    }

    private function formatText(array $payload): string
    {
        $tag = $payload['tag'] ?? 'perubahan';
        $count = (string)($payload['file_count'] ?? '0');
        $keys = $payload['config_keys'] ?? [];
        $keysStr = empty($keys) ? '-' : implode(', ', $keys);
        $modules = $payload['modules'] ?? [];
        $modStr = implode(', ', array_keys(array_filter($modules, fn($v) => !empty($v))));

        return sprintf(
            'Notifikasi perubahan (%s): %s file terdampak. Modul: %s. Config keys: %s.',
            $tag,
            $count,
            $modStr ?: '-',
            $keysStr
        );
    }
}

