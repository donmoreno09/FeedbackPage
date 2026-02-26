<?php
// home.php — Entry point for the feedback submission form.
// Shown after a successful login. Protected: guests are redirected by requireAuth().

// Bootstrap the application: autoloader, .env, session.
require_once __DIR__ . '/bootstrap.php';

// Create a FeedbackController, injecting a FeedbackRepository as its dependency.
// This is Dependency Injection: the controller receives the repository from outside
// rather than creating it internally.
//
// FeedbackController expects a RepositoryInterface — FeedbackRepository implements it.
// If you wanted to swap to a FileRepository, you'd change only this line.
//
// ->create() handles GET (show the blank form) and POST (validate and save).
(new App\Controllers\FeedbackController(
    new App\Repositories\FeedbackRepository() // The concrete storage implementation
))->create();
