<?php

/**
 * Custom error handler that forwards exceptions to Chatwork logging.
 */
class Errorhandler extends Fuel\Core\Errorhandler
{
    /**
     * Handle uncaught exceptions and forward them to the custom logger.
     *
     * @param \Throwable|\Exception $e
     * @return bool
     */
    public static function exception_handler($e)
    {
        try {
            // Forward exceptions to the custom log manager.
            \Log_Manager_Custom::send($e);
        } catch (\Throwable $internal) {
            // Avoid infinite loops in error handling.
        }

        return parent::exception_handler($e);
    }

    /**
     * Handle fatal errors on shutdown and forward them to the custom logger.
     *
     * @return void
     */
    public static function shutdown_handler()
    {
        try {
            $last_error = error_get_last();
            if ($last_error && in_array($last_error['type'], static::$fatal_levels)) {
                // Convert fatal errors to exceptions for consistent logging.
                $error = new \ErrorException(
                    $last_error['message'],
                    $last_error['type'],
                    0,
                    $last_error['file'],
                    $last_error['line']
                );
            
                \Log_Manager_Custom::send($error);
            }
        } catch (\Throwable $internal) {
            // Avoid infinite loops in error handling.
        }

        return parent::shutdown_handler();
    }
}
