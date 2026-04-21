<?php

namespace App\Console\Commands;

use App\Services\WecomService;
use Illuminate\Console\Command;

class SendWecomTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-wecom-test {message=测试消息}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    /**
     * 执行逻辑
     */
    public function handle(WecomService $wecom)
    {
        $this->info('开始发送企业微信消息...');

        $message = $this->argument('message');

        $res = $wecom->text($message);

        $this->line(json_encode($res, JSON_UNESCAPED_UNICODE));

        $this->info('发送完成');

        return Command::SUCCESS;
    }
}
