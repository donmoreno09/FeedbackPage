<?php
// AboutController.php — Handles the About page (/about.php).
// The simplest controller in the project: guard the route, render the view.
// It extends BaseController to inherit render(), redirect(), requireAuth().

namespace App\Controllers; // Belongs to the App\Controllers namespace

// No extra 'use' statements needed — BaseController is in the same namespace.

// Extends BaseController: AboutController IS a BaseController.
// It inherits all protected methods without rewriting them.
class AboutController extends BaseController
{
    // Handles GET /about.php — shows the About page.
    public function index(): void
    {
        // requireAuth() is inherited from BaseController.
        // If the user is not logged in, they are redirected to /index.php
        // and execution stops — the view below never loads for guests.
        $this->requireAuth();

        // render() is inherited from BaseController.
        // 'about' refers to views/about.php.
        // No data array is needed — the about page has no dynamic content.
        // The second argument defaults to [] when omitted.
        $this->render('about');
    } // End of index()
} // End of AboutController class
