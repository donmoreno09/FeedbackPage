<?php
// logout.php — Entry point for the logout action.
// Destroys the session and redirects to the login page.
// No view is rendered — this page is pure action with a redirect.

// Bootstrap the application: autoloader, .env, session.
// session_start() inside bootstrap.php is needed so session_destroy() has a session to destroy.
require_once __DIR__ . '/bootstrap.php';

// Create an AuthController and call logout().
// logout() calls AuthService::logout() (session_destroy) then redirects to /index.php.
(new App\Controllers\AuthController())->logout();
