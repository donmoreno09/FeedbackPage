<?php require __DIR__ . '/layout/header.php'; ?>
<!-- Include the shared header: HTML head, Bootstrap CSS, navbar, opening <main> div -->

    <!-- Page heading -->
    <h2>Past Feedback</h2>

    <?php if (empty($feedbacks)): ?>
    <!-- empty() returns true if $feedbacks is an empty array (no rows in the database yet) -->
    <!-- $feedbacks was passed here by FeedbackController->index() via render() -->

      <!-- lead: Bootstrap larger paragraph style; mt-3: margin-top spacing -->
      <p class="lead mt-3">There is no feedback yet.</p>

    <?php else: ?>
    <!-- If $feedbacks is NOT empty, loop over and display each one -->

      <?php foreach ($feedbacks as $item): ?>
      <!-- foreach loops over every row in the $feedbacks array -->
      <!-- Each $item is an associative array: ['id'=>..., 'name'=>..., 'email'=>..., 'body'=>..., 'date'=>...] -->

        <!-- card: Bootstrap component — a bordered box with optional header, body, footer -->
        <!-- my-3: margin top and bottom of 3 units; w-75: 75% of container width -->
        <div class="card my-3 w-75">

          <!-- card-body: Bootstrap inner padding for the card content -->
          <!-- text-center: centres all text inside -->
          <div class="card-body text-center">

            <?= htmlspecialchars($item['body']) ?>
            <!-- Outputs the feedback message text -->
            <!-- htmlspecialchars() prevents XSS: if the user submitted HTML/JS as feedback,
                 it displays as literal text instead of executing in the browser -->
            <!-- $item['body'] accesses the 'body' column of this database row -->

            <!-- text-secondary: Bootstrap grey text color for less prominent information -->
            <!-- mt-2: small margin-top to separate from the body text above -->
            <div class="text-secondary mt-2">
              By: <?= htmlspecialchars($item['name']) ?>
              <!-- $item['name'] is the name column from this row — also escaped with htmlspecialchars -->
              on <?= htmlspecialchars($item['date']) ?>
              <!-- $item['date'] is the TIMESTAMP column — MySQL formats it as "YYYY-MM-DD HH:MM:SS" -->
            </div>

          </div>
          <!-- End of card-body -->
        </div>
        <!-- End of card -->

      <?php endforeach; ?>
      <!-- Marks the end of the foreach loop -->

    <?php endif; ?>
    <!-- Marks the end of the if/else block -->

<?php require __DIR__ . '/layout/footer.php'; ?>
<!-- Include the shared footer -->
