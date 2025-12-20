<?php
$collectionMap = [];
foreach ($displayCollection as $col) {
  $collectionMap[$col['loan_id']][] = $col;
}
?>



<div class="container my-5">
  <h2 class="text-center mb-4"> Weekly Collections Per Borrower</h2>
  <div class="row justify-content-center g-4">

    <?php foreach ($displayBorrowerLoans as $borrower): ?>
      <div class="col-md-8">
        <div class="card shadow">
          <div class="card-body">
            <h4 class="card-title"><?= htmlspecialchars($borrower['name']) ?></h4>

            <hr>
            <h6 class="mb-3">Weekly Collections:</h6>
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <thead class="table-light">
                  <tr>
                    <th>Week</th>
                    <th>Date Collected</th>

                    <th>Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <?php

                  $collections = $collectionMap[$borrower['loan_id']] ?? [];
                  for ($i = 1; $i <= $borrower['terms']; $i++):
                    $weekData = array_filter($collections, fn($c) => $c['collection_week'] == $i);
                    $week = reset($weekData);
                  ?>
                    <tr>
                      <td>Week <?= $i ?></td>
                      <td><?= $week['collection_date'] ?? '—' ?></td>
                      <td>
                        <?php if (isset($week['amount_collected'])): ?>
                          ₱<?= number_format($week['amount_collected'], 2) ?>
                          <br>
                          <a href="views/EditCollection.view.php?id=<?= $week['collection_id'] ?>" class="btn btn-sm btn-warning mt-1">Edit</a>
                          <a href="includes/DeleteCollection.inc.php?id=<?= $week['collection_id'] ?>" class="btn btn-sm btn-danger mt-1" onclick="return confirm('Are you sure you want to delete this collection?')">Delete</a>
                        <?php else: ?>
                          —
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endfor; ?>
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</div>