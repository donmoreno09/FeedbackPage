<?php
// Database.php — Creates and holds a single PDO database connection.
// Uses the Singleton pattern: no matter how many times getInstance() is called,
// only ONE connection object ever exists per HTTP request.

namespace App\Core; // This class belongs to the App\Core namespace

// 'use' imports built-in PHP classes so we can write PDO instead of \PDO.
use PDO;          // PDO is PHP's modern database access layer
use PDOException; // PDOException is the error class PDO throws on failure

class Database
{
    // A static property belongs to the CLASS, not to any instance.
    // It persists across all calls to getInstance() within one request.
    // '?PDO' means the type can be either a PDO object OR null.
    // It starts as null because no connection exists yet.
    private static ?PDO $instance = null;

    // The constructor is private — this PREVENTS anyone from doing: new Database()
    // The only way to get a Database is through getInstance().
    // The body is empty because we don't need to do anything when constructing.
    private function __construct() {}

    // Static public method — called on the class: Database::getInstance()
    // Return type PDO means this always returns a PDO connection object.
    public static function getInstance(): PDO
    {
        // Only create a new connection if one doesn't already exist.
        // self:: refers to the current class (Database) inside a static method.
        if (self::$instance === null) {

            // Read credentials from $_ENV (populated earlier by EnvLoader::load()).
            // The ?? operator means: "use the left side if it exists, otherwise use the right side."
            // These fallback values protect against a missing .env file.
            $host = $_ENV['DB_HOST'] ?? 'db';       // MySQL server hostname
            $name = $_ENV['DB_NAME'] ?? 'feedback'; // Database name to connect to
            $user = $_ENV['DB_USER'] ?? '';          // MySQL username
            $pass = $_ENV['DB_PASS'] ?? '';          // MySQL password

            // The DSN (Data Source Name) tells PDO which driver to use and where the DB is.
            // 'mysql:' selects the MySQL driver.
            // 'host=' specifies the server — 'db' is the Docker service name.
            // 'dbname=' is the database to use after connecting.
            // 'charset=utf8mb4' sets character encoding — mb4 supports emoji and all Unicode.
            $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";

            // try/catch handles errors: code in 'try' runs normally,
            // and if it throws an exception, 'catch' handles it gracefully.
            try {
                // new PDO() opens the database connection.
                // The fourth argument is an array of options (attributes):
                self::$instance = new PDO($dsn, $user, $pass, [
                    // ERRMODE_EXCEPTION: if any query fails, PDO throws a PDOException.
                    // Without this, PDO silently returns false on errors — hard to debug.
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

                    // FETCH_ASSOC: when fetching rows, return associative arrays
                    // like ['name' => 'Alice'] instead of [0 => 'Alice'] or objects.
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                // If the connection fails, stop everything and show the error message.
                // $e->getMessage() returns a human-readable description of what went wrong.
                // In a production app, you would log this and show a friendly error page instead.
                die('Database connection failed: ' . $e->getMessage());
            }
        } // End of "if no instance yet" block

        // Return the existing connection (created above, or from a previous call).
        // Every caller in the same request gets the exact same PDO object.
        return self::$instance;
    } // End of getInstance()
} // End of Database class
