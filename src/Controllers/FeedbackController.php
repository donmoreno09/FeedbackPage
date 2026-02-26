<?php
// FeedbackController.php — Handles the two feedback-related pages:
// 1. index():  shows the list of all past feedback  (/feedback.php)
// 2. create(): shows and processes the submission form (/home.php)
// It depends on RepositoryInterface — NOT on FeedbackRepository directly.
// This means the storage backend could be swapped without changing this file.

namespace App\Controllers; // Belongs to the App\Controllers namespace

// Import the interface — the controller only knows about the contract,
// not the concrete class that implements it. This is Dependency Inversion.
use App\Interfaces\RepositoryInterface;

// Extends BaseController to inherit render(), redirect(), requireAuth()
class FeedbackController extends BaseController
{
    // Constructor Property Promotion (PHP 8.0+):
    // Writing 'private RepositoryInterface $repo' directly in the constructor
    // parameter list is shorthand for declaring the property AND assigning it.
    // Equivalent to:
    //   private RepositoryInterface $repo;
    //   public function __construct(RepositoryInterface $repo) { $this->repo = $repo; }
    //
    // The type hint 'RepositoryInterface' means PHP will reject any object
    // that does not implement that interface — it's a compile-time guarantee.
    public function __construct(private RepositoryInterface $repo) {}

    // Shows the list of all submitted feedback.
    // Called by /feedback.php
    public function index(): void
    {
        // Block unauthenticated users — redirect to login if not logged in.
        // requireAuth() is inherited from BaseController.
        $this->requireAuth();

        // Ask the repository for all feedback rows.
        // $this->repo could be a FeedbackRepository (MySQL), or any other
        // class that implements RepositoryInterface — the controller doesn't care.
        $feedbacks = $this->repo->getAll();

        // Pass the $feedbacks array to the view so it can loop over and display them.
        // render() is inherited from BaseController.
        $this->render('feedback', ['feedbacks' => $feedbacks]);
    } // End of index()

    // Shows the feedback submission form (GET) and handles its submission (POST).
    // Called by /home.php
    public function create(): void
    {
        // Block unauthenticated users before doing anything else.
        $this->requireAuth();

        // Initialise form field values as empty strings.
        // These are used to re-populate the form if validation fails,
        // so the user doesn't have to retype everything.
        // PHP allows chained assignment: all three get '' at once.
        $name = $body = $email = '';

        // Initialise error variables as null (null = "no error yet").
        // We use null instead of '' so we can check === null precisely later.
        $nameErr = $bodyErr = $emailErr = null;

        // Only process the form data if the browser made a POST request.
        // If the request is GET (user just visiting), skip this entire block.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // --- Validate the 'name' field ---
            // empty() returns true if the value is '', null, 0, [], false, or missing.
            if (empty($_POST['name'])) {
                $nameErr = 'Name is required.'; // Store the error message
            } else {
                // FILTER_SANITIZE_FULL_SPECIAL_CHARS converts < > " ' & to HTML entities.
                // This prevents XSS when the name is later displayed in the browser.
                $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            }

            // --- Validate the 'body' (feedback message) field ---
            if (empty($_POST['body'])) {
                $bodyErr = 'Feedback is required.'; // Store the error message
            } else {
                // Same sanitisation as name — convert special HTML characters.
                $body = filter_input(INPUT_POST, 'body', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            }

            // --- Validate the 'email' field ---
            if (empty($_POST['email'])) {
                $emailErr = 'Email is required.'; // Store the error message
            } else {
                // FILTER_VALIDATE_EMAIL checks that the input looks like a valid email.
                // Returns the email string if valid, or FALSE (boolean) if not.
                $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

                // We check === false (strict) because a valid email like '0@b.com'
                // would be falsy with a loose check (!$email) but is actually valid.
                if ($email === false) {
                    $emailErr = 'Invalid email address.'; // Store the error message
                    $email = ''; // Reset to empty string so the form field is blank
                }
            }

            // Only save to the database if ALL three fields passed validation.
            // If any error variable is still null, that field had no error.
            if ($nameErr === null && $bodyErr === null && $emailErr === null) {

                // compact() is the opposite of extract().
                // compact('name', 'email', 'body') creates:
                // ['name' => $name, 'email' => $email, 'body' => $body]
                // We pass this array to the repository's create() method.
                $this->repo->create(compact('name', 'email', 'body'));

                // After a successful save, redirect to the feedback list.
                // This implements the POST/Redirect/GET pattern:
                // redirecting after POST prevents the form from resubmitting
                // if the user refreshes the page.
                $this->redirect('/feedback.php'); // Also calls exit() — stops here
            }
        } // End of POST processing block

        // Render the feedback submission form.
        // This runs on: (a) first visit (GET), (b) failed validation (POST).
        // compact() builds the data array from all local variables by name.
        // The view receives $name, $email, $body (to re-fill fields)
        // and $nameErr, $bodyErr, $emailErr (to show error messages).
        $this->render('home', compact('name', 'email', 'body', 'nameErr', 'bodyErr', 'emailErr'));
    } // End of create()
} // End of FeedbackController class
