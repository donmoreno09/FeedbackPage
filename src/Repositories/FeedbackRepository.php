<?php
// FeedbackRepository.php — The only class that talks directly to the database
// for feedback-related data. It implements RepositoryInterface, meaning it
// MUST provide getAll() and create() — PHP enforces this at runtime.

namespace App\Repositories; // Belongs to the App\Repositories namespace

// Import the Database class so we can call Database::getInstance()
use App\Core\Database;

// Import the interface this class promises to implement
use App\Interfaces\RepositoryInterface;

// 'implements RepositoryInterface' is the promise: this class will provide
// concrete code for every method declared in the interface.
// If getAll() or create() were missing, PHP would throw a fatal error.
class FeedbackRepository implements RepositoryInterface
{
    // Retrieves every row from the feedback table, newest first.
    // Return type 'array' matches the interface's declaration.
    public function getAll(): array
    {
        // Get the shared PDO connection (Singleton — always the same object).
        // We don't create a new connection; we ask for the existing one.
        $pdo = Database::getInstance();

        // query() executes a simple SQL statement with no user input.
        // Because there are no variables in this SQL, there is no injection risk,
        // so plain query() is safe here (no prepared statement needed).
        // ORDER BY date DESC = most recently submitted feedback appears first.
        $stmt = $pdo->query('SELECT * FROM feedback ORDER BY date DESC');

        // fetchAll() retrieves ALL result rows at once as an array of arrays.
        // Because we set FETCH_ASSOC in Database, each row looks like:
        // ['id' => 1, 'name' => 'Alice', 'email' => 'a@b.com', 'body' => '...', 'date' => '...']
        return $stmt->fetchAll();
    } // End of getAll()

    // Inserts one new feedback record into the database.
    // $data is an associative array: ['name' => ..., 'email' => ..., 'body' => ...]
    // Return type 'void' matches the interface's declaration — we return nothing.
    public function create(array $data): void
    {
        // Get the shared PDO connection — same connection as getAll() would use.
        $pdo = Database::getInstance();

        // prepare() creates a PREPARED STATEMENT.
        // The placeholders :name, :email, :body are NOT yet filled in.
        // PDO sends this template to MySQL, which compiles the query structure.
        // This completely prevents SQL injection: user data is NEVER part of the SQL text.
        $stmt = $pdo->prepare(
            'INSERT INTO feedback (name, email, body) VALUES (:name, :email, :body)'
        );

        // execute() binds the actual values to the placeholders and runs the query.
        // The array maps placeholder names (keys) to real values from $data.
        // MySQL treats these values purely as data, never as SQL code.
        $stmt->execute([
            ':name'  => $data['name'],  // Binds $data['name'] to the :name placeholder
            ':email' => $data['email'], // Binds $data['email'] to the :email placeholder
            ':body'  => $data['body'],  // Binds $data['body'] to the :body placeholder
        ]);
    } // End of create()
} // End of FeedbackRepository class
