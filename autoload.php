<?php
// autoload.php — Registers a function that PHP calls automatically whenever
// it needs a class that has not been loaded yet. This replaces dozens of
// manual require_once statements scattered across files.

// spl_autoload_register() is a built-in PHP function that accepts a callback.
// PHP will call that callback every time it encounters an unknown class name.
spl_autoload_register(function (string $class): void {
    // $class is the full class name PHP is looking for,
    // e.g. "App\Controllers\FeedbackController"

    // This is the namespace prefix that ALL our classes start with.
    // The double backslash \\ is needed because \ is an escape character
    // in PHP strings, so \\ means a single literal backslash character.
    $prefix = 'App\\';

    // strncmp() compares the first N characters of two strings.
    // strlen($prefix) gives us 4 (length of "App\").
    // If the class name does NOT start with "App\", this autoloader
    // should ignore it — another autoloader might handle it.
    // !== 0 means "they are NOT equal", so we return early and do nothing.
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return; // Exit the function — this class is not ours to handle
    }

    // substr() cuts a string starting from a given position.
    // strlen($prefix) = 4, so we strip the first 4 characters ("App\").
    // "App\Controllers\FeedbackController" becomes "Controllers\FeedbackController"
    $relative = substr($class, strlen($prefix));

    // __DIR__ is a PHP magic constant — always the absolute path to the
    // directory that contains THIS file (the project root).
    // str_replace('\\', '/', $relative) converts backslashes to forward
    // slashes so they work as directory separators on any OS.
    // We append '.php' because PHP files always end with that extension.
    // Result example: /var/www/html/src/Controllers/FeedbackController.php
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';

    // file_exists() checks if the file actually exists before loading it.
    // This prevents a fatal error if a wrong class name is requested.
    if (file_exists($file)) {
        require $file; // Load the file — PHP now knows about that class
    }
}); // End of spl_autoload_register call
