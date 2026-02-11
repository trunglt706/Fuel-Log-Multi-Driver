<?php

/**
 * Chatwork handler for the Vanila project.
 */
class Log_Projects_Vanila_ChatworkHandler extends \Log_Abstract_ChannelHandler
{
    /**
     * @return string
     */
    protected function getChannelName(): string
    {
        return 'chatwork';
    }

    /**
     * @param \Throwable $e
     * @return string
     */
    protected function buildMessage(\Throwable $e): string
    {
        return "🔥 PROJECT VANILA ERROR 🔥\n"
            . "Env: " . \Fuel::$env . "\n"
            . "Message: {$e->getMessage()}\n"
            . "File: {$e->getFile()}:{$e->getLine()}\n"
            . "Time: " . date('Y-m-d H:i:s');
    }

    /**
     * @param string $message
     * @return void
     */
    protected function dispatch(string $message): void
    {
        $driver = new \Log_Drivers_ChatworkDriver();
        $driver->send($message, $this->channelConfig);
    }
}
