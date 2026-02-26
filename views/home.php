<?php require __DIR__ . '/layout/header.php'; ?>
<!-- Include the shared header: HTML head, Bootstrap CSS, navbar, opening <main> div -->
<!-- __DIR__ is the absolute path to the views/ directory -->
<!-- '/layout/header.php' navigates into the layout subdirectory -->

    <!-- Display the restaurant logo image -->
    <!-- /img/don.jpg — absolute path served from the project root by Apache -->
    <!-- max-width:150px keeps the image from being too large -->
    <!-- alt="logo" is the fallback text for screen readers and broken images -->
    <img src="/img/don.jpg" class="mb-3" style="max-width:150px;" alt="logo">

    <!-- Page heading -->
    <h2>Feedback</h2>

    <!-- lead: Bootstrap class for slightly larger, lighter paragraph text -->
    <!-- text-center: centres the text horizontally -->
    <p class="lead text-center">Leave feedback for Don Moreno's crash course</p>

    <!-- The form submits to /home.php via POST -->
    <!-- FeedbackController->create() handles both GET (display) and POST (process) -->
    <!-- mt-4: margin-top spacing; w-75: 75% of the container width -->
    <form action="/home.php" method="POST" class="mt-4 w-75">

      <!-- Name field group -->
      <div class="mb-3">
        <!-- Label connected to the name input via for/id -->
        <label for="name" class="form-label">Name</label>

        <!-- form-control: Bootstrap input styling -->
        <!-- The ternary expression adds Bootstrap's 'is-invalid' class when $nameErr is truthy -->
        <!-- 'is-invalid' makes the border red and shows the .invalid-feedback div below -->
        <!-- $nameErr is null on first load and on successful submit, a string on validation failure -->
        <input type="text"
               class="form-control <?= $nameErr ? 'is-invalid' : '' ?>"
               id="name" name="name"
               placeholder="Enter your name"
               value="<?= htmlspecialchars($name) ?>">
               <!-- value re-populates the field with what the user typed if validation failed -->
               <!-- htmlspecialchars() escapes the value to prevent XSS in the attribute -->

        <!-- invalid-feedback: Bootstrap class — only visible when the sibling input has 'is-invalid' -->
        <!-- Shows the specific error message for this field -->
        <!-- ?? '' provides an empty string if $nameErr is null, preventing a PHP notice -->
        <div class="invalid-feedback"><?= htmlspecialchars($nameErr ?? '') ?></div>
      </div>
      <!-- End of name field group -->

      <!-- Email field group -->
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>

        <!-- type="email" enables browser-level email format hint (not relied on for security) -->
        <!-- Same is-invalid pattern as the name field -->
        <input type="email"
               class="form-control <?= $emailErr ? 'is-invalid' : '' ?>"
               id="email" name="email"
               placeholder="Enter your email"
               value="<?= htmlspecialchars($email) ?>">
               <!-- value re-fills email on failed validation -->

        <div class="invalid-feedback"><?= htmlspecialchars($emailErr ?? '') ?></div>
      </div>
      <!-- End of email field group -->

      <!-- Feedback message field group -->
      <div class="mb-3">
        <label for="body" class="form-label">Feedback</label>

        <!-- textarea is a multi-line text input — better for longer messages -->
        <!-- No 'value' attribute: textarea content goes BETWEEN the tags -->
        <textarea class="form-control <?= $bodyErr ? 'is-invalid' : '' ?>"
                  id="body" name="body"
                  placeholder="Enter your feedback"><?= htmlspecialchars($body) ?></textarea>
                  <!-- htmlspecialchars($body) re-fills the textarea with the user's previous input -->

        <div class="invalid-feedback"><?= htmlspecialchars($bodyErr ?? '') ?></div>
      </div>
      <!-- End of feedback message field group -->

      <!-- Submit button group -->
      <div class="mb-3">
        <!-- type="submit" triggers the form POST when clicked -->
        <!-- btn btn-dark: dark Bootstrap button style; w-100: full width -->
        <button type="submit" class="btn btn-dark w-100">Send</button>
      </div>

    </form>
    <!-- End of feedback submission form -->

<?php require __DIR__ . '/layout/footer.php'; ?>
<!-- Include the shared footer: closing </div></main>, footer tag, Bootstrap JS, </body></html> -->
