<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PlanNotifyCommandTest extends TestCase
{
    public function test_done_status_sends_expected_payload(): void
    {
        $this->configureEnabledTelegram();

        Http::fake([
            'https://api.telegram.org/botbot-test-token/sendMessage' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1],
            ], 200),
        ]);

        $this->artisan('plan:notify', [
            'status' => 'done',
            '--title' => 'Master Plasma',
            '--summary' => 'CRUD master plasma selesai',
            '--ref' => 'TASK-123',
            '--actor' => 'agent-mjs',
        ])->assertExitCode(0);

        Http::assertSent(function (Request $request): bool {
            $text = (string) ($request->data()['text'] ?? '');

            return str_contains($text, '✅ PLAN DONE')
                && str_contains($text, '*Title:* Master Plasma')
                && str_contains($text, '*Actor:* agent-mjs')
                && str_contains($text, '*Summary:* CRUD master plasma selesai')
                && str_contains($text, '*Reference:* TASK-123');
        });
    }

    public function test_failed_status_sends_expected_payload(): void
    {
        $this->configureEnabledTelegram();

        Http::fake([
            'https://api.telegram.org/botbot-test-token/sendMessage' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 2],
            ], 200),
        ]);

        $this->artisan('plan:notify', [
            'status' => 'failed',
            '--title' => 'Kontrak',
            '--summary' => 'Validasi kontrak gagal',
            '--ref' => 'TASK-124',
            '--actor' => 'agent-mjs',
        ])->assertExitCode(0);

        Http::assertSent(function (Request $request): bool {
            $text = (string) ($request->data()['text'] ?? '');

            return str_contains($text, '❌ PLAN FAILED')
                && str_contains($text, '*Title:* Kontrak')
                && str_contains($text, '*Summary:* Validasi kontrak gagal')
                && str_contains($text, '*Reference:* TASK-124');
        });
    }

    public function test_status_must_be_done_or_failed(): void
    {
        $this->configureEnabledTelegram();
        Http::fake();

        $this->artisan('plan:notify', [
            'status' => 'queued',
            '--title' => 'Tugas',
            '--summary' => 'Ringkasan',
            '--ref' => 'REF-1',
            '--actor' => 'agent-mjs',
        ])->assertExitCode(1);

        Http::assertNothingSent();
    }

    public function test_it_returns_success_exit_code_when_notification_is_disabled(): void
    {
        Config::set('services.telegram.notify_enabled', false);
        Http::fake();

        $this->artisan('plan:notify', [
            'status' => 'done',
            '--title' => 'Tugas',
            '--summary' => 'Ringkasan',
            '--ref' => 'REF-2',
            '--actor' => 'agent-mjs',
        ])->assertExitCode(0);

        Http::assertNothingSent();
    }

    public function test_it_returns_failure_exit_code_when_configuration_is_invalid(): void
    {
        Config::set('services.telegram.notify_enabled', true);
        Config::set('services.telegram.bot_token', null);
        Config::set('services.telegram.chat_id', null);
        Config::set('services.telegram.parse_mode', 'Markdown');
        Config::set('services.telegram.api_base_url', 'https://api.telegram.org');
        Http::fake();

        $this->artisan('plan:notify', [
            'status' => 'done',
            '--title' => 'Tugas',
            '--summary' => 'Ringkasan',
            '--ref' => 'REF-3',
            '--actor' => 'agent-mjs',
        ])->assertExitCode(1);

        Http::assertNothingSent();
    }

    private function configureEnabledTelegram(): void
    {
        Config::set('services.telegram.notify_enabled', true);
        Config::set('services.telegram.bot_token', 'bot-test-token');
        Config::set('services.telegram.chat_id', '123456');
        Config::set('services.telegram.parse_mode', 'Markdown');
        Config::set('services.telegram.api_base_url', 'https://api.telegram.org');
    }
}
