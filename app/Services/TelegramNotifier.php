<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class TelegramNotifier
{
    /**
     * @return array{
     *     success: bool,
     *     disabled: bool,
     *     message: string,
     *     status_code: int|null
     * }
     */
    public function sendMessage(string $message): array
    {
        $config = config('services.telegram', []);
        $isEnabled = (bool) ($config['notify_enabled'] ?? false);

        if (! $isEnabled) {
            Log::info('Telegram notification skipped because it is disabled.');

            return [
                'success' => false,
                'disabled' => true,
                'message' => 'Telegram notification is disabled.',
                'status_code' => null,
            ];
        }

        $token = trim((string) ($config['bot_token'] ?? ''));
        $chatId = trim((string) ($config['chat_id'] ?? ''));
        $parseMode = trim((string) ($config['parse_mode'] ?? 'Markdown'));
        $apiBaseUrl = rtrim((string) ($config['api_base_url'] ?? 'https://api.telegram.org'), '/');

        if ($token === '' || $chatId === '') {
            Log::error('Telegram notification failed because configuration is invalid.', [
                'has_token' => $token !== '',
                'has_chat_id' => $chatId !== '',
            ]);

            return [
                'success' => false,
                'disabled' => false,
                'message' => 'Invalid Telegram configuration: TELEGRAM_BOT_TOKEN and TELEGRAM_CHAT_ID are required.',
                'status_code' => null,
            ];
        }

        $endpoint = sprintf('%s/bot%s/sendMessage', $apiBaseUrl, $token);

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post($endpoint, [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => $parseMode,
                    'disable_web_page_preview' => true,
                ]);
        } catch (Throwable $exception) {
            $normalizedError = $this->normalizeError(null, $exception);

            Log::error('Telegram notification failed on network/request exception.', [
                'error' => $normalizedError,
            ]);

            return [
                'success' => false,
                'disabled' => false,
                'message' => $normalizedError,
                'status_code' => null,
            ];
        }

        if ($response->successful() && (bool) $response->json('ok') === true) {
            Log::info('Telegram notification delivered successfully.', [
                'telegram_status' => $response->status(),
            ]);

            return [
                'success' => true,
                'disabled' => false,
                'message' => 'Telegram notification sent.',
                'status_code' => $response->status(),
            ];
        }

        $normalizedError = $this->normalizeError($response);

        Log::error('Telegram notification rejected by API.', [
            'telegram_status' => $response->status(),
            'error' => $normalizedError,
        ]);

        return [
            'success' => false,
            'disabled' => false,
            'message' => $normalizedError,
            'status_code' => $response->status(),
        ];
    }

    private function normalizeError(?Response $response = null, ?Throwable $exception = null): string
    {
        if ($exception !== null) {
            return 'Telegram request failed: '.$exception->getMessage();
        }

        if ($response === null) {
            return 'Telegram request failed: unknown error.';
        }

        $description = $response->json('description');

        if (is_string($description) && $description !== '') {
            return sprintf('Telegram API error (%d): %s', $response->status(), $description);
        }

        $body = trim($response->body());

        if ($body !== '') {
            return sprintf('Telegram API error (%d): %s', $response->status(), Str::limit($body, 250));
        }

        return sprintf('Telegram API error (%d): empty error response.', $response->status());
    }
}
