  <div class="container my-5">
    <h2 class="text-center mb-4">Borrowers</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">

      <?php if (empty($displayBorrowerLoans)): ?>
        <div class="col">
          <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
              <strong>No Borrower Yet</strong>
            </div>
          </div>
        </div>
      <?php else: ?>
        <?php foreach ($displayBorrowerLoans as $borrower):
          if (number_format($borrower['total_amount'], 2) != number_format($borrower['loan_balance'], 2)) {
            $disabled_button = 'disabled';
          }

        ?>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($borrower['name']) ?></h5>
                <p class="card-text">
                  <strong>Loan Amount:</strong> <?= number_format($borrower['loan_amount'], 2) ?><br>
                  <strong>Interest:</strong> <?= number_format($borrower['interest'], 2) ?><br>
                  <strong>Total Amount:</strong> <?= number_format($borrower['total_amount'], 2) ?><br>
                  <strong>Remaining Balance:</strong> <?= number_format($borrower['loan_balance'], 2) ?><br>
                  <strong>Weekly Payment:</strong> <?= number_format($borrower['weekly_due_amount'], 2) ?><br>
                  <strong>Loan Date:</strong> <?= htmlspecialchars($borrower['loan_date']) ?><br>
                  <strong>Due Date:</strong> <?= htmlspecialchars($borrower['due_date']) ?><br>
                  <strong>Number of Weeks:</strong> <?= (int)$borrower['terms'] ?>

                </p>
              </div>
              <div class="card-footer bg-white">
                <button class="btn btn-sm btn-primary" onclick="window.location.href='views/EditBorrower.view.php?id=<?= $borrower['borrower_id'] ?>'" <?= $disabled_button ?>>Edit</button>
                <a href="includes/DeleteBorrower.inc.php?id=<?= $borrower['borrower_id'] ?>" class="btn btn-sm btn-danger"
                  onclick="return confirm('Delete this borrower?')">Delete</a>
              </div>
            </div>
          </div>
          <?php unset($disabled_button); ?>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </div>