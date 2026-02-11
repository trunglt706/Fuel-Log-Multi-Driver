<?php

/**
 * Contract for log drivers.
 */
interface Log_Contracts_DriverInterface
{
    /**
     * @param string $message
     * @param array $config
     * @return void
     */
    public function send(string $message, array $config): void;
}
