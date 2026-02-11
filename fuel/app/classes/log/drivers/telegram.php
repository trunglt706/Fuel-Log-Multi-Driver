<?php

/**
 * Telegram log driver.
 */
class Log_Drivers_TelegramDriver implements Log_Contracts_DriverInterface
{
    /**
     * Send a message to Telegram.
     *
     * @param string $message
     * @param array $config
     * @return void
     */
    public function send(string $message, array $config): void
    {
        if (empty($config['bot_token']) || empty($config['chat_id'])) {
            return;
        }

        try {
            $url = "https://api.telegram.org/bot{$config['bot_token']}/sendMessage";

            $data = [
                'chat_id' => $config['chat_id'],
                'text'    => $message,
            ];

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POSTFIELDS => $data,
            ]);
            curl_exec($ch);
            curl_close($ch);
        } catch (\Throwable $th) {
            // Không throw lại để tránh infinite loop
        }
    }
}
