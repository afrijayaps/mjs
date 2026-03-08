<?php

namespace App\Console\Commands;

use App\Services\TelegramNotifier;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class PlanNotifyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'plan:notify
        {status : Allowed values: done|failed}
        {--title= : Task title}
        {--summary= : Task summary}
        {--ref= : Link or reference ID}
        {--actor= : Actor name (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Telegram notification for plan/task completion status.';

    public function handle(TelegramNotifier $notifier): int
    {
        $status = Str::lower((string) $this->argument('status'));

        if (! in_array($status, ['done', 'failed'], true)) {
            $this->error('Invalid status. Use one of: done, failed.');

            return self::FAILURE;
        }

        $title = trim((string) $this->option('title'));
        $summary = trim((string) $this->option('summary'));
        $reference = trim((string) $this->option('ref'));
        $actor = trim((string) $this->option('actor'));

        if ($title === '' || $summary === '' || $reference === '') {
            $this->error('Options --title, --summary, and --ref are required.');

            return self::FAILURE;
        }

        if ($actor === '') {
            $actor = 'system';
        }

        $message = $this->buildMessage(
            $status,
            $title,
            $actor,
            $summary,
            $reference,
            Carbon::now('UTC')->format('Y-m-d H:i:s \U\T\C')
        );

        $result = $notifier->sendMessage($message);

        if ($result['disabled'] === true) {
            $this->warn('Telegram notification disabled. Command completed without sending.');

            return self::SUCCESS;
        }

        if ($result['success'] === true) {
            $this->info('Telegram notification sent successfully.');

            return self::SUCCESS;
        }

        $this->error('Telegram notification failed: '.$result['message']);

        return self::FAILURE;
    }

    private function buildMessage(
        string $status,
        string $title,
        string $actor,
        string $summary,
        string $reference,
        string $utcTimestamp
    ): string {
        $header = $status === 'done' ? '✅ PLAN DONE' : '❌ PLAN FAILED';

        return implode("\n", [
            $header,
            '*Title:* '.$this->escapeMarkdown($title),
            '*Actor:* '.$this->escapeMarkdown($actor),
            '*Summary:* '.$this->escapeMarkdown($summary),
            '*UTC:* '.$this->escapeMarkdown($utcTimestamp),
            '*Reference:* '.$this->escapeMarkdown($reference),
        ]);
    }

    private function escapeMarkdown(string $value): string
    {
        return str_replace(
            ['\\', '_', '*', '[', ']', '(', ')', '`'],
            ['\\\\', '\\_', '\\*', '\\[', '\\]', '\\(', '\\)', '\\`'],
            $value
        );
    }
}
