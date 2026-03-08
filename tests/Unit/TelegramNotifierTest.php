<?php

namespace Tests\Unit;

use App\Services\TelegramNotifier;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramNotifierTest extends TestCase
{
    public function test_it_skips_when_notification_is_disabled(): void
    {
        Config::set('services.telegram.notify_enabled', false);
        Http::fake();

        $result = app(TelegramNotifier::class)->sendMessage('Hello');

        $this->assertFalse($result['success']);
        $this->assertTrue($result['disabled']);
        $this->assertSame('Telegram notification is disabled.', $result['message']);
        Http::assertNothingSent();
    }

    public function test_it_fails_when_required_configuration_is_missing(): void
    {
        Config::set('services.telegram.notify_enabled', true);
        Config::set('services.telegram.bot_token', '');
        Config::set('services.telegram.chat_id', '');
        Config::set('services.telegram.parse_mode', 'Markdown');
        Config::set('services.telegram.api_base_url', 'https://api.telegram.org');
        Http::fake();

        $result = app(TelegramNotifier::class)->sendMessage('Hello');

        $this->assertFalse($result['success']);
        $this->assertFalse($result['disabled']);
        $this->assertNull($result['status_code']);
        $this->assertStringContainsString('Invalid Telegram configuration', $result['message']);
        Http::assertNothingSent();
    }

    public function test_it_sends_message_successfully_when_telegram_returns_ok(): void
    {
        Config::set('services.telegram.notify_enabled', true);
        Config::set('services.telegram.bot_token', 'bot-test-token');
        Config::set('services.telegram.chat_id', '123456');
        Config::set('services.telegram.parse_mode', 'Markdown');
        Config::set('services.telegram.api_base_url', 'https://api.telegram.org');

        Http::fake([
            'https://api.telegram.org/botbot-test-token/sendMessage' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 10],
            ], 200),
        ]);

        $result = app(TelegramNotifier::class)->sendMessage('Hello Telegram');

        $this->assertTrue($result['success']);
        $this->assertFalse($result['disabled']);
        $this->assertSame(200, $result['status_code']);

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();

            return $request->url() === 'https://api.telegram.org/botbot-test-token/sendMessage'
                && $data['chat_id'] === '123456'
                && $data['parse_mode'] === 'Markdown'
                && $data['text'] === 'Hello Telegram';
        });
    }

    public function test_it_normalizes_api_error_message_when_telegram_rejects_request(): void
    {
        Config::set('services.telegram.notify_enabled', true);
        Config::set('services.telegram.bot_token', 'bot-test-token');
        Config::set('services.telegram.chat_id', '123456');
        Config::set('services.telegram.parse_mode', 'Markdown');
        Config::set('services.telegram.api_base_url', 'https://api.telegram.org');

        Http::fake([
            'https://api.telegram.org/botbot-test-token/sendMessage' => Http::response([
                'ok' => false,
                'description' => 'Bad Request: chat not found',
            ], 400),
        ]);

        $result = app(TelegramNotifier::class)->sendMessage('Hello Telegram');

        $this->assertFalse($result['success']);
        $this->assertFalse($result['disabled']);
        $this->assertSame(400, $result['status_code']);
        $this->assertStringContainsString('Bad Request: chat not found', $result['message']);
    }
}
