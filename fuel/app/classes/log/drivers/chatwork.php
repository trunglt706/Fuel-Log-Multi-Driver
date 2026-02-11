<?php

/**
 * Chatwork log driver.
 */
class Log_Drivers_ChatworkDriver implements Log_Contracts_DriverInterface
{
    /**
     * Send a message to Chatwork.
     *
     * @param string $message
     * @param array $config
     * @return void
     */
    public function send(string $message, array $config): void
    {
        if (empty($config['api_token']) || empty($config['room_id'])) {
            return;
        }

        try {

            $url = "https://api.chatwork.com/v2/rooms/{$config['room_id']}/messages";

            // Chatwork khuyến nghị format trong [info]
            $body = "[info][title]SYSTEM ERROR[/title]\n{$message}\n[/info]";

            $postData = http_build_query([
                'body' => $body
            ]);

            $headers = [
                "X-ChatWorkToken: {$config['api_token']}",
                "Content-Type: application/x-www-form-urlencoded"
            ];

            $ch = curl_init($url);

            curl_setopt_array($ch, [
                CURLOPT_POST            => true,
                CURLOPT_RETURNTRANSFER  => true,
                CURLOPT_POSTFIELDS      => $postData,
                CURLOPT_HTTPHEADER      => $headers,
                CURLOPT_CONNECTTIMEOUT  => 3,
                CURLOPT_TIMEOUT         => 5,
            ]);
            curl_exec($ch);
            curl_close($ch);
        } catch (\Throwable $e) {
            // Không throw lại để tránh infinite loop
        }
    }
}
