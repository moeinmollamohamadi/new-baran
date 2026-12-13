<?php


namespace Kavoshgaran\FCM;


use Illuminate\Support\Facades\Http;

class HttpV1
{
    const COLLAPSE_KEYS = [
        'CHANNEL_1',
        'CHANNEL_2',
        'CHANNEL_3',
        'CHANNEL_4',
    ];

    const TTL_IMMEDIATE_OR_NEVER = 0;
    const TTL_MAX = 4 * 7 * 24 * 60 * 60;
    const TTL_24H = 24 * 60 * 60;

    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_HIGH = 'high';

    private string $URL = '';

    protected array $message = [];

    private function __construct(string $project)
    {
        $this->URL = "https://fcm.googleapis.com/v1/projects/{$project}/messages:send";
    }

    public static function TokenTargetingInstance(string $project, string $reg_id): HttpV1
    {
        return (new self($project))->setToken($reg_id);
    }

    public static function TopicTargetingInstance(string $project, string $topic): HttpV1
    {
        return (new self($project))->setTopic($topic);
    }

    public static function ConditionTargetingInstance(string $project, string $condition): HttpV1
    {
        return (new self($project))->setCondition($condition);
    }

    private function setToken($reg_id): HttpV1
    {
        $this->message['token'] = $reg_id;
        return $this;
    }

    private function setTopic($topic): HttpV1
    {
        $this->message['topic'] = $topic;
        return $this;
    }

    private function setCondition($condition): HttpV1
    {
        $this->message['condition'] = $condition;
        return $this;
    }

    public function setData(array $message): HttpV1
    {
        $this->message['data'] = $message;
        return $this;
    }

    public function setNotification(string $title, string $body, string $image = null): HttpV1
    {
        $this->message['notification'] = [
            'title' => $title,
            'body' => $body,
            'image' => $image,
        ];
        return $this;
    }

    public function setAndroidconfig(array $config): HttpV1
    {
        $this->message['android'] = $config;
        return $this;
    }

    public function getAndroidconfig(): array
    {
        return $this->message['android'] ?? [];
    }

    public function setWebconfig(array $config): HttpV1
    {
        $this->message['webpush'] = $config;
        return $this;
    }

    public function getWebconfig(): array
    {
        return $this->message['webpush'] ?? [];
    }

    public function setApnsconfig(array $config): HttpV1
    {
        $this->message['apns'] = $config;
        return $this;
    }

    public function getApnsconfig(): array
    {
        return $this->message['apns'] ?? [];
    }

    public function send()
    {
        $key = config('services.google.fcm.httpv1.key', '');

        $res = Http::asForm()
            ->withHeaders([
                "Content-Type" => "application/json",
                "Authorization" => "Bearer $key",
            ])
            ->post($this->URL, [
                'validate_only' => !env('SEND_PUSH', true),
                'Message' => $this->message,
            ]);

        if ($res->status() == 404) return 'unregistered';
    }
}
