# Logging Architecture

This document describes the logging flow and its main components.

## Flow

Exception_Base
  -> Log_Manager_Custom
    -> Project detection (URL segment or exception file path)
      -> log.map (config/log.php)
        -> Log_Projects_*_ChatworkHandler / Log_Projects_*_TelegramHandler
          -> Log_Abstract_ChannelHandler (implements Log_Contracts_ChannelHandlerInterface)
            -> Log_Drivers_ChatworkDriver / Log_Drivers_TelegramDriver

## Component Responsibilities

- Exception_Base
  - Base application exception type that forwards itself to Log_Manager_Custom.
- Errorhandler
  - Global error handler that forwards uncaught exceptions and fatal errors to Log_Manager_Custom.
- Log_Manager_Custom
  - Entry point for logging; detects the project, loads log map, and dispatches to handlers.
- log.map (config/log.php)
  - Maps project keys to channel handler classes.
- Log_Contracts_ChannelHandlerInterface
  - Contract for channel handlers.
- Log_Abstract_ChannelHandler
  - Common logic for building messages and dispatching to drivers.
- Log_Projects_* handlers
  - Project-specific message formatting per channel.
- Log_Drivers_* (Telegram / Chatwork)
  - Sends the final message to external services.
