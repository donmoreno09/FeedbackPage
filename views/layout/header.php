<!DOCTYPE html>
<!-- DOCTYPE tells the browser this is an HTML5 document -->
<html lang="en">
<!-- lang="en" helps screen readers and search engines know the language -->
<head>
  <!-- meta charset sets the character encoding — utf-8 supports all languages and emoji -->
  <meta charset="UTF-8">
  <!-- viewport meta makes the page scale correctly on mobile devices -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5 CSS from a CDN — provides all the utility classes (navbar, card, btn, etc.) -->
  <!-- integrity= is a Subresource Integrity hash — the browser refuses the file if it's tampered with -->
  <!-- crossorigin="anonymous" allows the CDN request without sending cookies -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <!-- The browser tab title -->
  <title>Don Moreno's</title>
</head>
<body>

<!-- Bootstrap navbar — a responsive top navigation bar -->
<!-- navbar-expand-sm: the hamburger menu collapses on screens smaller than 'sm' (576px) -->
<!-- navbar-light bg-light: light background with dark text -->
<!-- mb-4: Bootstrap utility — margin-bottom of 4 units (~24px) -->
<nav class="navbar navbar-expand-sm navbar-light bg-light mb-4">
  <!-- container: Bootstrap class that centres content with max-width and side padding -->
  <div class="container">
    <!-- navbar-brand: the logo/name on the left of the navbar -->
    <!-- Clicking it goes to /home.php (the feedback form) -->
    <a class="navbar-brand" href="/home.php">Don Moreno's</a>

    <!-- This button only appears on small screens — it toggles the collapsed menu -->
    <!-- data-bs-toggle="collapse" and data-bs-target="#navbarNav" are Bootstrap JS attributes -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <!-- The three horizontal lines icon -->
      <span class="navbar-toggler-icon"></span>
    </button>

    <?php if (\App\Services\AuthService::isLoggedIn()): ?>
    <!-- This entire nav block only renders if the user is logged in -->
    <!-- The backslash before App\ is needed here because this file has no namespace declaration -->
    <!-- Without it, PHP would look for AuthService in the global namespace and fail -->
    <!-- isLoggedIn() checks $_SESSION['username'] — true if the user logged in -->

      <!-- collapse navbar-collapse: hidden on mobile until the button is pressed -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <!-- navbar-nav ms-auto: ms-auto pushes the menu links to the RIGHT side -->
        <ul class="navbar-nav ms-auto">
          <!-- Each nav-item is one link in the menu -->
          <li class="nav-item">
            <a class="nav-link" href="/home.php">Home</a>
            <!-- /home.php → FeedbackController->create() → the submit form -->
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/feedback.php">Feedback</a>
            <!-- /feedback.php → FeedbackController->index() → the list -->
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/about.php">About</a>
            <!-- /about.php → AboutController->index() → the about page -->
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/logout.php">Logout</a>
            <!-- /logout.php → AuthController->logout() → destroys session, redirects -->
          </li>
        </ul>
      </div>
    <?php endif; ?>
    <!-- End of the "if logged in" block — guests see no nav links -->

  </div>
  <!-- End of container -->
</nav>
<!-- End of navbar -->

<!-- main is a semantic HTML5 tag — tells browsers this is the primary content area -->
<main>
  <!-- container: centres content horizontally -->
  <!-- d-flex flex-column align-items-center: Bootstrap flexbox that stacks children vertically and centres them -->
  <div class="container d-flex flex-column align-items-center">
  <!-- This opening div is closed by footer.php -->
