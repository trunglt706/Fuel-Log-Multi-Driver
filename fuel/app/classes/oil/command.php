<?php
namespace Oil;

class Command extends \Oil\Command
{
    public static function run($args)
    {
        try {
            return parent::run($args);
        }
        catch (\Throwable $e) {

            \Log_Manager_Custom::send($e);

            throw $e;
        }
    }
}
