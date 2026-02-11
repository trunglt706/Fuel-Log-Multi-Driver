<?php

/**
 * Base handler for log channels (Chatwork, Telegram, etc.).
 */
abstract class Log_Abstract_ChannelHandler implements Log_Contracts_ChannelHandlerInterface
{
    protected string $project;
    protected array $channelConfig = [];

    /**
     * @param string $project
     */
    public function __construct(string $project)
    {
        $this->project = $project;
        $this->channelConfig = $this->resolveChannelConfig();
    }

    /**
     * @return string
     */
    abstract protected function getChannelName(): string;

    /**
     * @param \Throwable $e
     * @return string
     */
    abstract protected function buildMessage(\Throwable $e): string;

    /**
     * @param string $message
     * @return void
     */
    abstract protected function dispatch(string $message): void;

    /**
     * @param \Throwable $exception
     * @return void
     */
    public function send(\Throwable $exception): void
    {
        $message = $this->buildFullTrace($exception);
        $this->dispatch($message);
    }

    /**
     * @return array
     */
    protected function resolveChannelConfig(): array
    {
        return \Config::get(
            "log.projects.{$this->project}." . $this->getChannelName(),
            []
        );
    }

    /**
     * @param \Throwable $e
     * @return string
     */
    protected function buildFullTrace(\Throwable $e): string
    {
        return $this->buildMessage($e)
            . "\n\nFile: {$e->getFile()}"
            . "\nLine: {$e->getLine()}"
            . "\nTrace:\n" . $e->getTraceAsString();
    }
}
