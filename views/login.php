<!DOCTYPE html>
<!-- This view is a standalone page — it does NOT use the shared header/footer layout -->
<!-- because it is shown to unauthenticated users and has a different centered design -->
<html lang="en">
<head>
  <!-- UTF-8 character encoding -->
  <meta charset="UTF-8">
  <!-- Responsive viewport for mobile devices -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5 CSS for styling -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <!-- Browser tab title -->
  <title>Login — Don Moreno's</title>
</head>
<body>

<!-- d-flex justify-content-center align-items-center: Bootstrap flexbox that centres its child -->
<!-- both horizontally (justify-content-center) and vertically (align-items-center) -->
<!-- min-height:100vh makes this div fill the entire browser window height -->
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

  <!-- w-100: fill the full width of the parent flex container -->
  <!-- max-width:400px: but never wider than 400px — keeps the form compact -->
  <div class="w-100" style="max-width:400px;">

    <!-- mb-4: margin-bottom spacing; text-center: centres the heading -->
    <h2 class="mb-4 text-center">Login</h2>

    <?php if ($error): ?>
    <!-- $error was passed here by AuthController via render('login', ['error' => $error]) -->
    <!-- It is either null (no error) or a string message (login failed) -->
    <!-- 'if ($error)' is true when $error is a non-empty string -->

      <!-- alert alert-danger: Bootstrap red error box -->
      <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
        <!-- the "echo shorthand" tag outputs a value directly -->
        <!-- htmlspecialchars() converts < > " & to safe HTML entities -->
        <!-- This prevents XSS: if $error somehow contained HTML, it would display as text -->
      </div>
    <?php endif; ?>
    <!-- End of error message block -->

    <!-- The form submits to /index.php via POST -->
    <!-- action="/index.php" sends the data to the login entry point -->
    <!-- method="POST" sends data in the request body (not visible in the URL) -->
    <form action="/index.php" method="POST">

      <!-- mb-3: Bootstrap spacing between form groups -->
      <div class="mb-3">
        <!-- for="username" connects this label to the input with id="username" -->
        <!-- Clicking the label focuses the input — improves accessibility -->
        <label for="username" class="form-label">Username</label>
        <!-- form-control: Bootstrap class that styles the input field -->
        <!-- name="username" is how PHP reads this as $_POST['username'] -->
        <!-- required: browser-level validation — prevents submission if empty -->
        <input type="text" class="form-control" id="username" name="username" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <!-- type="password" masks the typed characters with dots -->
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <!-- btn btn-dark: Bootstrap dark-coloured button -->
      <!-- w-100: full width — stretches to match the form -->
      <!-- type="submit" makes this button submit the form when clicked -->
      <button type="submit" class="btn btn-dark w-100">Login</button>

    </form>
    <!-- End of login form -->

  </div>
</div>
<!-- End of centred container -->

<!-- Bootstrap JS — needed for interactive components (not strictly required here but kept for consistency) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
</script>
</body>
</html>
