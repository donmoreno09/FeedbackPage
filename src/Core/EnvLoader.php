<?php
// EnvLoader.php — Reads a .env file and stores every key=value pair
// into PHP's $_ENV superglobal so the rest of the application can
// access configuration values without hardcoding them in source files.

// Every file in src/ declares which namespace it belongs to.
// This tells PHP: "The class defined in this file lives under App\Core."
// The namespace must match the folder path (src/Core/) for the autoloader to work.
namespace App\Core;

// The class has only one purpose: loading environment variables from a file.
// Having one class do one thing is the Single Responsibility Principle.
class EnvLoader
{
    // 'public' means this method can be called from anywhere.
    // 'static' means it belongs to the class itself, not to an instance.
    // Calling it looks like: EnvLoader::load('/path/to/.env')
    // 'string $path' is a type-hinted parameter — PHP will reject non-strings.
    // ': void' means this method returns nothing — it only has side effects ($_ENV).
    public static function load(string $path): void
    {
        // file_exists() checks whether the file actually exists on disk.
        // If the .env file is missing (e.g. on a fresh clone), we silently
        // do nothing instead of crashing the whole application.
        if (!file_exists($path)) {
            return; // Stop here — nothing to load
        }

        // file() reads the entire file and returns it as an array of lines.
        // FILE_IGNORE_NEW_LINES strips the newline character (\n) from each line.
        // FILE_SKIP_EMPTY_LINES skips blank lines entirely.
        // The | between flags means "use both options at the same time" (bitwise OR).
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        // Loop over every line in the file one at a time.
        foreach ($lines as $line) {

            // trim() removes leading and trailing whitespace from the line.
            // str_starts_with() checks if the trimmed line begins with '#'.
            // Lines starting with # are comments in .env files — skip them.
            if (str_starts_with(trim($line), '#')) {
                continue; // Jump to the next line in the loop
            }

            // str_contains() checks if the '=' character exists anywhere in the line.
            // A valid KEY=VALUE line must contain '='.
            // If there's no '=', this line is malformed — skip it.
            if (!str_contains($line, '=')) {
                continue; // Jump to the next line in the loop
            }

            // explode() splits a string by a delimiter and returns an array.
            // The third argument '2' means "split at most into 2 parts".
            // This is important: if the VALUE itself contains '=' (e.g. a base64 string),
            // only the FIRST '=' is used as the separator.
            // Array destructuring [ $key, $value ] assigns the two parts to variables.
            // e.g. "DB_HOST=db" → $key = "DB_HOST", $value = "db"
            [$key, $value] = explode('=', $line, 2);

            // trim() removes any accidental spaces around the key name.
            // e.g. " DB_HOST " becomes "DB_HOST"
            $key = trim($key);

            // trim() removes any accidental spaces around the value.
            // e.g. " db " becomes "db"
            $value = trim($value);

            // Make sure the key is not an empty string before storing it.
            // An empty key would create a useless entry in $_ENV.
            if ($key !== '') {
                // $_ENV is a PHP superglobal — a special array accessible everywhere.
                // We store the value using the key name as the array index.
                // e.g. $_ENV['DB_HOST'] = 'db'
                $_ENV[$key] = $value;
            }
        } // End of foreach loop
    } // End of load() method
} // End of EnvLoader class
