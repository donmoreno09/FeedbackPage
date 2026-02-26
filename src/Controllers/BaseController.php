<?php
// BaseController.php — An abstract base class that provides shared utilities
// to all controllers. No controller should repeat these methods — they inherit them.
// 'abstract' means this class can NEVER be instantiated with 'new BaseController()'.
// It only exists to be extended by concrete controllers.

namespace App\Controllers; // Belongs to the App\Controllers namespace

// Import AuthService so requireAuth() can check the session
use App\Services\AuthService;

// 'abstract class' — cannot be used directly, only extended.
// Think of it as a template or blueprint for real controllers.
abstract class BaseController
{
    // 'protected' means: accessible inside this class AND inside any subclass,
    // but NOT accessible from outside the class hierarchy.
    // This method loads and renders a view file, passing data to it.
    // $view: the name of the view file (without path or .php extension)
    // $data: an associative array of variables to make available in the view
    // array $data = [] means the parameter is optional; default is an empty array
    protected function render(string $view, array $data = []): void
    {
        // extract() takes an associative array and creates local variables from it.
        // ['name' => 'Alice', 'email' => 'a@b.com'] becomes:
        // $name = 'Alice' and $email = 'a@b.com'
        // The view file (included below) can then use $name, $email, etc. directly.
        extract($data);

        // require loads and executes a PHP file.
        // __DIR__ is the absolute path to the directory of THIS file (src/Controllers/).
        // '/../..' goes up two directory levels to the project root.
        // Then we navigate into views/ and append the view name and .php extension.
        // Example: render('feedback') loads /var/www/html/views/feedback.php
        // Because this require is inside a method, the view runs in this scope
        // and can access all the variables created by extract() above.
        require __DIR__ . '/../../views/' . $view . '.php';
    } // End of render()

    // Sends an HTTP redirect response to the browser and stops execution.
    // $url: the destination URL, e.g. '/index.php' or '/home.php'
    protected function redirect(string $url): void
    {
        // header() sends a raw HTTP header to the browser.
        // 'Location: /home.php' tells the browser to immediately request that URL.
        // This is how HTTP redirects work (status code 302 Found).
        header('Location: ' . $url);

        // exit() stops ALL further PHP execution immediately.
        // Without this, PHP would continue running the rest of the controller
        // method even after sending the redirect header — which could cause bugs.
        exit();
    } // End of redirect()

    // Checks that the visitor is logged in.
    // If they are not, redirects them to the login page and stops execution.
    // Call this at the top of any method that requires authentication.
    protected function requireAuth(): void
    {
        // AuthService::isLoggedIn() returns true if $_SESSION['username'] is set.
        // The ! (NOT) operator inverts it: if NOT logged in, redirect.
        if (!AuthService::isLoggedIn()) {
            // redirect() sends the browser to the login page AND calls exit(),
            // so no code after this line runs for unauthenticated users.
            $this->redirect('/index.php');
        }
        // If we reach here, the user IS logged in — continue normally.
    } // End of requireAuth()
} // End of BaseController abstract class
