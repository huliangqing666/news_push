<?php

namespace App\Services;

class WecomService
{
    protected string $webhook;

    public function __construct()
    {
        $this->webhook = config('services.wecom.webhook');
    }

    /**
     * 发送文本消息
     */
    public function text(string $content)
    {
        $data = [
            "msgtype" => "text",
            "text" => [
                "content" => $content
            ]
        ];

        return $this->request($data);
    }

    /**
     * 统一请求方法
     */
    protected function request(array $data)
    {
        $ch = curl_init($this->webhook);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_POSTFIELDS => json_encode($data, JSON_UNESCAPED_UNICODE),
            curl_setopt($ch, CURLOPT_SSL_VERIFYSTATUS, false)

        ]);

        $res = curl_exec($ch);


        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return [
                'success' => false,
                'error' => $error
            ];
        }

        curl_close($ch);

        return json_decode($res, true);
    }
}
