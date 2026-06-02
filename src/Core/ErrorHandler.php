<?php

namespace Core;

class ErrorHandler
{
    public static function handleException(\Throwable $exception): void
    {
        error_log($exception->getMessage());

        http_response_code(500);

        if ($_ENV['APP_ENV'] === 'development') {
            echo "<h1>An error occurred</h1>";
            echo "<p>" . $exception->getMessage() . "</p>";
            echo "<pre>" . $exception->getTraceAsString() . "</pre>";
        } else {
            echo "<h1>An error occurred</h1>";
            echo "<p>Please try again later</p>";
        }
    }

    public static function handleError(
        int $errno,
        string $errstr,
        string $errfile,
        int $errline
    ): bool {
        throw new \ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
}
