<?php
/**
 * Fuel is a fast, lightweight, community driven PHP 5.4+ framework.
 *
 * @package    Fuel
 * @version    1.8.2
 * @author     Fuel Development Team
 * @license    MIT License
 * @copyright  2010 - 2019 Fuel Development Team
 * @link       https://fuelphp.com
 */

// Bootstrap the framework - THIS LINE NEEDS TO BE FIRST!
require COREPATH.'bootstrap.php';

// Add framework overload classes here
\Autoloader::add_classes(array(
    'Errorhandler' => APPPATH.'classes/exception/my_errorhandler.php',
    'Log_Manager_Custom' => APPPATH.'classes/log/manager_custom.php',
    'Log_Abstract_ChannelHandler' => APPPATH.'classes/log/abstracts/channel_handler.php',
    'Log_Contracts_ChannelHandlerInterface' => APPPATH.'classes/log/interfaces/channel_handler.php',
    'Log_Contracts_DriverInterface' => APPPATH.'classes/log/interfaces/driver.php',
    'Log_Drivers_ChatworkDriver' => APPPATH.'classes/log/drivers/chatwork.php',
    'Log_Drivers_TelegramDriver' => APPPATH.'classes/log/drivers/telegram.php',
    'Log_Projects_Mensest_ChatworkHandler' => APPPATH.'classes/log/projects/mensest/chatwork.php',
    'Log_Projects_Mensest_TelegramHandler' => APPPATH.'classes/log/projects/mensest/telegram.php',
    'Log_Projects_Menvani_ChatworkHandler' => APPPATH.'classes/log/projects/menvani/chatwork.php',
    'Log_Projects_Menvani_TelegramHandler' => APPPATH.'classes/log/projects/menvani/telegram.php',

    'Oil\\Command' => APPPATH.'classes/oil/command.php',
));

// Register the autoloader
\Autoloader::register();

/**
 * Your environment.  Can be set to any of the following:
 *
 * Fuel::DEVELOPMENT
 * Fuel::TEST
 * Fuel::STAGING
 * Fuel::PRODUCTION
 */
Fuel::$env = Arr::get($_SERVER, 'FUEL_ENV', Arr::get($_ENV, 'FUEL_ENV', getenv('FUEL_ENV') ?: Fuel::DEVELOPMENT));

// Initialize the framework with the config file.
\Fuel::init('config.php');