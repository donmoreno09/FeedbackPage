<?php
// AuthService.php — Handles everything related to user authentication.
// All methods are static because this class has no object state of its own —
// it reads and writes the $_SESSION superglobal which PHP manages globally.

namespace App\Services; // Belongs to the App\Services namespace

class AuthService
{
    // 'const' defines a constant — a value that never changes at runtime.
    // 'private' means only code inside THIS class can read these constants.
    // In a real application, credentials would be stored hashed in the database.
    // Here they are hardcoded for simplicity — this is a learning project.
    private const VALID_USERNAME = 'john';    // The only accepted username
    private const VALID_PASSWORD = 'password'; // The only accepted password

    // Attempts to log in with the given credentials.
    // Returns true if login succeeded, false if it failed.
    // 'string' type hints ensure both parameters must be strings.
    public static function login(string $username, string $password): bool
    {
        // === is strict equality — checks both value AND type.
        // self::VALID_USERNAME accesses the constant defined above.
        // Both conditions must be true (&&) for login to succeed.
        if ($username === self::VALID_USERNAME && $password === self::VALID_PASSWORD) {

            // $_SESSION is a superglobal array that persists across requests
            // as long as the browser keeps the session cookie.
            // Storing the username here marks the user as "logged in".
            $_SESSION['username'] = $username;

            return true; // Signal success to the caller (AuthController)
        }

        return false; // Credentials did not match — signal failure
    } // End of login()

    // Destroys the current session, logging the user out.
    // After this, $_SESSION is empty and the user is treated as a guest.
    public static function logout(): void
    {
        session_destroy(); // Built-in PHP function — clears all session data
    } // End of logout()

    // Checks whether the current visitor has a valid session (is logged in).
    // Returns true if logged in, false if not.
    public static function isLoggedIn(): bool
    {
        // isset() returns true if the array key exists AND is not null.
        // If $_SESSION['username'] was set during login(), this returns true.
        return isset($_SESSION['username']);
    } // End of isLoggedIn()

    // Returns the username of the currently logged-in user.
    // The '?string' return type means it can return either a string OR null.
    // It returns null when nobody is logged in.
    public static function getUser(): ?string
    {
        // The ?? (null coalescing) operator returns the left side if it exists,
        // or the right side (null) if the key doesn't exist in $_SESSION.
        return $_SESSION['username'] ?? null;
    } // End of getUser()
} // End of AuthService class
