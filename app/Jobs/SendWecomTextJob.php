<?php

namespace App\Jobs;

use App\Models\WecomMessage;
use App\Services\WecomService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SendWecomTextJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $content,
        public ?int $messageId = null
    ) {
        $this->onQueue('wecom');
    }

    public function handle(WecomService $wecom): void
    {
        $msg = null;
        if ($this->messageId !== null) {
            try {
                $msg = WecomMessage::query()->findOrFail($this->messageId);
                $msg->update(['status' => 'sending']);
            } catch (ModelNotFoundException) {
                $msg = null;
            }
        }

        $res = $wecom->text($this->content);

        $ok = is_array($res) && (
            (array_key_exists('errcode', $res) && (int) $res['errcode'] === 0)
            || (array_key_exists('success', $res) && $res['success'] === true)
        );

        if ($msg) {
            $msg->update([
                'status' => $ok ? 'sent' : 'failed',
                'sent_at' => $ok ? now() : null,
                'last_response' => json_encode($res, JSON_UNESCAPED_UNICODE),
                'last_error' => $ok ? null : json_encode($res, JSON_UNESCAPED_UNICODE),
            ]);
        }

        if (!$ok) {
            throw new \RuntimeException('WeCom webhook send failed');
        }
    }

    public function failed(Throwable $e): void
    {
        if ($this->messageId === null) {
            return;
        }

        $msg = WecomMessage::query()->find($this->messageId);
        if (!$msg) {
            return;
        }

        $msg->update([
            'status' => 'failed',
            'last_error' => $msg->last_error ?: $e->getMessage(),
        ]);
    }
}
