<?php

/**
 * Base application exception that forwards itself to the custom logger.
 */
class Exception_Base extends \Fuel\Core\FuelException
{
    /**
     * Create a base exception and immediately forward it to the logger.
     *
     * @param string $message
     * @param int $code
     * @param \Throwable|null $previous
     */
    public function __construct($message = "", $code = 0, \Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);

        \Log_Manager_Custom::send($this);
    }
}
