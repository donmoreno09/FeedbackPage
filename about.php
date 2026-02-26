<?php
// about.php — Entry point for the About page.
// Static content only — no database queries needed.
// Protected: guests are redirected to login by requireAuth().

// Bootstrap the application: autoloader, .env, session.
require_once __DIR__ . '/bootstrap.php';

// Create an AboutController and call index().
// No dependency injection needed — AboutController has no constructor parameters.
// ->index() checks auth and renders views/about.php.
(new App\Controllers\AboutController())->index();
