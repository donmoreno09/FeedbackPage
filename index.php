<?php
// index.php — Entry point for the login page.
// This file is the first thing Apache runs when the browser requests /.
// It is intentionally tiny: bootstrap the app, then hand off to the controller.

// require_once loads bootstrap.php exactly once (safe to call multiple times).
// bootstrap.php sets up: PSR-4 autoloader, $_ENV from .env, session_start().
// Everything the application needs to run is ready after this single line.
require_once __DIR__ . '/bootstrap.php';

// Create an AuthController and immediately call loginPage() on it.
// Thanks to the autoloader, PHP finds App\Controllers\AuthController
// at src/Controllers/AuthController.php automatically — no require needed.
// loginPage() decides whether to show the form (GET) or process it (POST).
(new App\Controllers\AuthController())->loginPage();
