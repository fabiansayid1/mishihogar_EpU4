<?php
declare(strict_types=1);

namespace App\utils;

class SimpleLogger
{
    private static string $logFile = __DIR__ . '/../../logs/app.log';

    public static function log(string $level, string $message): void
    {
        $dir = dirname(self::$logFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $date = date('Y-m-d H:i:s');
        $user = $_SESSION['user_email'] ?? 'invitado';
        $entry = "[$date] [$level] [Usuario: $user] $message" . PHP_EOL;
        @file_put_contents(self::$logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    public static function info(string $message): void
    {
        self::log('INFO', $message);
    }

    public static function warning(string $message): void
    {
        self::log('WARNING', $message);
    }

    public static function error(string $message): void
    {
        self::log('ERROR', $message);
    }
}
