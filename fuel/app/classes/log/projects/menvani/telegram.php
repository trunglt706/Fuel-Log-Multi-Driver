<?php

/**
 * Telegram handler for the Menvani project.
 */
class Log_Projects_Menvani_TelegramHandler extends \Log_Abstract_ChannelHandler
{
    /**
     * @return string
     */
    protected function getChannelName(): string
    {
        return 'telegram';
    }

    /**
     * @param \Throwable $e
     * @return string
     */
    protected function buildMessage(\Throwable $e): string
    {
        return "[PROJECT MENVANI]\n"
            . $e->getMessage()
            . "\nFile: {$e->getFile()}:{$e->getLine()}";
    }

    /**
     * @param string $message
     * @return void
     */
    protected function dispatch(string $message): void
    {
        $driver = new \Log_Drivers_TelegramDriver();
        $driver->send($message, $this->channelConfig);
    }
}
