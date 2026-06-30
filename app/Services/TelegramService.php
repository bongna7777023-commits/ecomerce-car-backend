<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $token;
    protected string $chatId;

    public function __construct()
    {
        $this->token = config('services.telegram.bot_token');
        $this->chatId = config('services.telegram.chat_id');
    }

    public function send(string $message): void
    {
        if (empty($this->token) || empty($this->chatId)) {
            Log::warning('Telegram credentials not configured.');
            return;
        }

        Http::post("https://api.telegram.org/bot{$this->token}/sendMessage", [
            'chat_id' => $this->chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
        ]);
    }

    public function sendOrderNotification(array $orderData): void
    {
        $message = view('telegram.order', $orderData)->render();
        $this->send($message);
    }
}
