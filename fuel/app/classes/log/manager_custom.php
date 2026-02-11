<?php

/**
 * Custom log manager that routes exceptions to configured channel handlers.
 */
class Log_Manager_Custom
{
    /**
     * Dispatch an exception to the configured handlers.
     *
     * @param \Throwable $e
     * @return void
     */
    public static function send(\Throwable $e): void
    {
        \Log::error('Log_Manager_Custom: Sending exception to handlers', ['exception' => $e]);
        try {
            \Config::load('log', true);
            $project = self::detectProjectFromUrl();

            if (!$project) {
                $project = self::detectProjectFromFile($e);
            }

            if (!$project) {
                $project = self::detectFromCli();
            }

            if (!$project) return;

            $map = \Config::get('log.map', []);

            if (!isset($map[$project])) return;

            foreach ($map[$project] as $handlerClass) {

                if (!class_exists($handlerClass)) continue;

                $handler = new $handlerClass($project);

                if ($handler instanceof \Log_Contracts_ChannelHandlerInterface) {
                    $handler->send($e);
                }
            }
        } catch (\Throwable $internal) {
            // tránh loop vô hạn
        }
    }

    /**
     * Detect project by URL segment.
     *
     * @return string|null
     */
    protected static function detectProjectFromUrl(): ?string
    {
        if (!\Fuel::$is_cli) {
            $uri = trim(\Input::uri(), '/');
            $segment = explode('/', $uri)[0] ?? null;

            $map = \Config::get('log.map', []);

            return isset($map[$segment]) ? $segment : null;
        }

        return null;
    }

    /**
     * Detect project by exception file path.
     *
     * @param \Throwable $e
     * @return string|null
     */
    protected static function detectProjectFromFile(\Throwable $e): ?string
    {
        $file = $e->getFile();
        $map = \Config::get('log.map', []);

        foreach (array_keys($map) as $project_key) {
            if (strpos($file, $project_key) !== false) {
                return $project_key;
            }
        }

        return null;
    }

    protected static function detectFromCli(): ?string
    {
        if (!\Fuel::$is_cli) {
            return null;
        }

        global $argv;

        if (!isset($argv[2])) {
            return null;
        }

        // Ví dụ: a:cron
        $task = $argv[2];

        if (strpos($task, ':') !== false) {
            $project = explode(':', $task)[0];
        } else {
            $project = $task;
        }

        $map = \Config::get('log_channels.map', []);

        return isset($map[$project]) ? $project : null;
    }
}
