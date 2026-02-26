<?php
// RepositoryInterface.php — Defines a CONTRACT that any data-storage class must follow.
// An interface only declares WHAT methods must exist — not HOW they work.
// Think of it like a job description: "this role requires these skills."

namespace App\Interfaces; // Belongs to the App\Interfaces namespace

// 'interface' keyword declares an interface — it cannot be instantiated with 'new'.
// Any class that writes 'implements RepositoryInterface' MUST provide
// concrete implementations of every method listed here, or PHP will crash.
interface RepositoryInterface
{
    // Declares a method that retrieves ALL feedback records from storage.
    // ': array' means the implementing class MUST return an array.
    // There is no body (no { }) — interfaces only declare signatures, not logic.
    public function getAll(): array;

    // Declares a method that saves ONE new feedback record into storage.
    // 'array $data' means the caller passes an associative array like:
    // ['name' => 'Alice', 'email' => 'a@b.com', 'body' => 'Great course!']
    // ': void' means the method returns nothing — it only has a side effect (saving data).
    public function create(array $data): void;
} // End of RepositoryInterface
