<?php

class Logger
{
    public static function log(string $module, string $action, string $details = ''): void
    {
        $logDir = dirname(LOG_FILE);
        if(!is_dir($logDir)) mkdir($logDir, 0755, true);

        $datetime   = date('Y-m-d H:i:s');
        $ip         = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
        $method     = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $user       = isset($_SESSION['userId']) 
                        ? "User#{$_SESSION['userId']} ({$_SESSION['userName']})" 
                        : 'Visitor';

        $line = sprintf(
            "[%s] | IP: %s | %s | %s | Route: %s/%s | Details: %s" . PHP_EOL,
            $datetime,
            $ip,
            $user,
            $method,
            $module,
            $action,
            $details ?: '-'
        );

        file_put_contents(LOG_FILE, $line, FILE_APPEND | LOCK_EX);
    }
}