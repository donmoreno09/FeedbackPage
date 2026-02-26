<?php
// bootstrap.php — The single startup file that every entry point includes first.
// It initialises three things in order: autoloader → environment → session.
// "Bootstrap" means "prepare everything before the real work begins".

// require_once loads a file exactly once, even if this line runs multiple times.
// __DIR__ is the absolute path to this file's directory (the project root),
// making the path reliable regardless of where PHP is called from.
require_once __DIR__ . '/autoload.php'; // Register the PSR-4 class autoloader

// The 'use' keyword imports a class into the current file's scope.
// Without this line we would have to write App\Core\EnvLoader::load() every time.
// With it, we can just write EnvLoader::load().
use App\Core\EnvLoader;

// Load the .env file and put every KEY=VALUE pair into PHP's $_ENV superglobal.
// This must happen BEFORE anything tries to read database credentials,
// because Database::getInstance() reads from $_ENV.
// __DIR__ . '/.env' builds the absolute path to the .env file.
EnvLoader::load(__DIR__ . '/.env');

// session_status() returns a constant describing the current session state.
// PHP_SESSION_NONE means no session has been started yet in this request.
// We check this before calling session_start() to avoid the warning
// "session already started" that would appear if called twice.
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Start (or resume) the PHP session — makes $_SESSION available
}
