<?php

/**
 * Contract for log channel handlers.
 */
interface Log_Contracts_ChannelHandlerInterface
{
    /**
     * @param \Throwable $exception
     * @return void
     */
    public function send(\Throwable $exception): void;
}
