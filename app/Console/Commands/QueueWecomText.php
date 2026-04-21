<?php

namespace App\Console\Commands;

use App\Jobs\SendWecomTextJob;
use App\Models\WecomMessage;
use Carbon\Carbon;
use Illuminate\Console\Command;

class QueueWecomText extends Command
{
    protected $signature = 'app:wecom:queue-text
                            {message : 要发送的文本}
                            {--delay-seconds= : 延迟多少秒后发送}
                            {--delay-at= : 指定发送时间(例如 2026-04-21 18:30:00)}';

    protected $description = '使用 Redis 队列(可延迟)发送企业微信机器人文本消息';

    public function handle(): int
    {
        $message = (string) $this->argument('message');

        $delaySeconds = $this->option('delay-seconds');
        $delayAt = $this->option('delay-at');

        $record = WecomMessage::query()->create([
            'content' => $message,
            'queue' => 'wecom',
            'status' => 'queued',
            'queued_at' => now(),
        ]);

        $job = new SendWecomTextJob($message, $record->id);

        if (!empty($delayAt)) {
            $at = Carbon::parse($delayAt);
            $record->update(['scheduled_at' => $at]);
            dispatch($job)->delay($at);
            $this->info("已入队，计划在 {$at->toDateTimeString()} 发送");
            return Command::SUCCESS;
        }

        if ($delaySeconds !== null && $delaySeconds !== '') {
            $seconds = max(0, (int) $delaySeconds);
            $record->update(['scheduled_at' => now()->addSeconds($seconds)]);
            dispatch($job)->delay(now()->addSeconds($seconds));
            $this->info("已入队，延迟 {$seconds} 秒发送");
            return Command::SUCCESS;
        }

        dispatch($job);
        $this->info('已入队，尽快发送');

        return Command::SUCCESS;
    }
}

