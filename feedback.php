<?php
// feedback.php — Entry point for the past feedback list page.
// Shows all previously submitted feedback, newest first.
// Protected: guests are redirected to login by requireAuth().

// Bootstrap the application: autoloader, .env, session.
require_once __DIR__ . '/bootstrap.php';

// Create a FeedbackController and inject a FeedbackRepository.
// Same pattern as home.php — the controller is reused for both
// the submission form (create) and the list view (index).
// ->index() fetches all rows from the database and renders them.
(new App\Controllers\FeedbackController(
    new App\Repositories\FeedbackRepository() // The concrete storage implementation
))->index();
