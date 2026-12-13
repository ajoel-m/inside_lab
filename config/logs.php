<?php
declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

$configuredLog = getenv('APP_LOG_FILE');
$logFile = $configuredLog ?: __DIR__ . '/../logs/php_error.log';
$logDirectory = dirname($logFile);
if (!is_dir($logDirectory) && !@mkdir($logDirectory, 0700, true) && !is_dir($logDirectory)) {
    throw new RuntimeException('Cannot initialize private logs');
}
if (is_link($logDirectory) || is_link($logFile)
    || ($configuredLog && (fileperms($logDirectory) & 077) !== 0)
    || (!is_file($logFile) && !@touch($logFile))
    || !@chmod($logDirectory, 0700) || !@chmod($logFile, 0600)
    || !is_writable($logFile)) {
    throw new RuntimeException('Cannot initialize private logs');
}
ini_set('error_log', $logFile);
