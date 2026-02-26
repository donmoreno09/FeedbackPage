<?php
// AuthController.php — Handles the two authentication actions:
// 1. loginPage(): shows the login form and processes its submission
// 2. logout(): destroys the session and redirects to the login page
// By extending BaseController, it inherits render(), redirect(), requireAuth().

namespace App\Controllers; // Belongs to the App\Controllers namespace

// Import AuthService to delegate credential checking and session management
use App\Services\AuthService;

// 'extends BaseController' means AuthController IS a BaseController.
// It inherits all protected methods: render(), redirect(), requireAuth().
class AuthController extends BaseController
{
    // Handles both GET (show the form) and POST (process the form) for /index.php
    public function loginPage(): void
    {
        // If the user is already logged in, there's no point showing the login form.
        // Redirect them straight to the home page instead.
        if (AuthService::isLoggedIn()) {
            $this->redirect('/home.php'); // redirect() also calls exit() — stops here
        }

        // $error will hold an error message string, or null if there's no error.
        // We start it as null because the page hasn't been submitted yet.
        $error = null;

        // $_SERVER['REQUEST_METHOD'] tells us how the browser made this request.
        // 'POST' means the user submitted the login form.
        // 'GET' means the user just visited the page (no form submission yet).
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // filter_input() reads from a specific input source (INPUT_POST = $_POST)
            // and applies a filter to sanitise or validate the value.
            // FILTER_SANITIZE_SPECIAL_CHARS converts < > " ' & to HTML entities,
            // preventing XSS attacks where a user submits HTML/JS as their username.
            // The ?? '' fallback means: if the field is missing, use an empty string.
            $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';

            // The password is read directly — no sanitisation — because we compare it
            // as-is. Sanitising might alter special characters and break the comparison.
            $password = $_POST['password'] ?? ''; // ?? '' fallback if field is missing

            // Delegate the actual credential check to AuthService.
            // If it returns true, login succeeded and the session was set.
            if (AuthService::login($username, $password)) {
                $this->redirect('/home.php'); // Go to the feedback form — stops here
            } else {
                // Credentials were wrong — set an error message to show in the view.
                $error = 'Invalid username or password.';
            }
        } // End of POST processing block

        // Render the login view, passing the $error variable.
        // If $error is null, the view shows no error message.
        // If $error is a string, the view shows it in a red alert box.
        // This render() call runs for: (a) first page load (GET), (b) failed login (POST).
        $this->render('login', ['error' => $error]);
    } // End of loginPage()

    // Handles /logout.php — destroys the session and sends the user home.
    public function logout(): void
    {
        // Delegate session destruction to AuthService.
        // After this, $_SESSION is empty and the user is no longer logged in.
        AuthService::logout();

        // Send the user back to the login page.
        // redirect() also calls exit(), so nothing after this line runs.
        $this->redirect('/index.php');
    } // End of logout()
} // End of AuthController class
