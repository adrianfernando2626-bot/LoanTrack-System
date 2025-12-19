<?php


include 'classes/Dbh.classes.php';
include 'classes/DisplayData.classes.php';
include 'classes/Notification.classes.php';
$displayclass = new DisplayData();

//Get data collection from db
$displayBorrowerLoans = $displayclass->displayBorrowerLoans();

//Get data collection from db
$displayCollection = $displayclass->displayCollection();
$disabled_button = null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Debt Collection System</title>
  <link href="CSS/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    const toggle = document.getElementById('darkModeToggle');
    toggle.addEventListener('change', () => {
      document.body.classList.toggle('dark-mode');
    });
  </script>

</head>

<body class="bg-light">
  <div class="container-header d-flex justify-content-between align-items-center">
    <h5>Baby Bangko</h5>
    <div class="toggle-switch">
      <label class="form-check-label" for="darkModeToggle">🌙 Dark Mode</label>
      <input class="form-check-input" type="checkbox" id="darkModeToggle">
    </div>
  </div>
  <div class="container py-5">

    <div class="row justify-content-center g-5">

      <!-- Add Borrower Form -->
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-primary text-white text-center">
            <h5>Add Borrower</h5>
          </div>
          <div class="card-body">
            <form method="POST" action="includes/AddBorrower.inc.php">
              <div class="mb-3">
                <label for="name" class="form-label">Borrower Name</label>
                <input type="text" class="form-control" id="name" name="name" required />
              </div>
              <div class="mb-3">
                <label for="amount" class="form-label">Loan Amount</label>
                <input type="number" class="form-control" id="amount" name="amount" min="0" step="0.01" required />
              </div>
              <div class="mb-3">
                <label for="amount" class="form-label">Weeks</label>
                <input type="number" class="form-control" id="terms" name="terms" min="0" step="0.01" required />
              </div>
              <div class="mb-3">
                <label for="loan_date" class="form-label">Loan Date</label>
                <input type="date" class="form-control" id="loan_date" name="loan_date" required />
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-success px-4">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Add Collection Form -->
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-success text-white text-center">
            <h5>Add Collection</h5>
          </div>
          <div class="card-body">
            <form method="POST" action="includes/AddCollection.inc.php">
              <div class="mb-3">
                <label for="loan_id" class="form-label">Borrower</label>
                <select class="form-select" id="loan_id" name="loan_id" required>
                  <option value="">-- Select Borrower --</option>
                  <?php
                  foreach ($displayBorrowerLoans as $borrowers) {
                    echo "<option value=\"{$borrowers['loan_id']}\">" . htmlspecialchars($borrowers['name']) . "</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="mb-3">
                <label for="week" class="form-label">Week Number (1 to 8)</label>
                <input type="number" class="form-control" id="week" name="week" min="1" max="8" required />
              </div>
              <div class="mb-3">
                <label for="collection_date" class="form-label">Collection Date</label>
                <input type="date" class="form-control" id="collection_date" name="collection_date" required />
              </div>
              <div class="mb-3">
                <label for="amount_collected" class="form-label">Amount Collected</label>
                <input type="number" class="form-control" id="amount_collected" name="amount_collected" min="0" step="0.01" required />
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-success px-4">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Borrowers Display -->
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
                <a href="Update Page/EditBorrower.php?id=<?= $borrower['borrower_id'] ?>" class="btn btn-sm btn-primary" <?= $disabled_button ?>>Edit</a>
                <a href="includes/DeleteBorrower.inc.php?id=<?= $borrower['borrower_id'] ?>" class="btn btn-sm btn-danger"
                  onclick="return confirm('Delete this borrower?')">Delete</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </div>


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
                            <a href="Update Page/EditCollection.php?id=<?= $week['collection_id'] ?>" class="btn btn-sm btn-warning mt-1">Edit</a>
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

  <?php
  $msg = $_GET['msg'] ?? null;

  $alert = new SweetAlert($msg);
  $data = $alert->setSweetAlert();

  if ($data):
  ?>
    <script>
      Swal.fire({
        icon: <?= json_encode($data['icon']) ?>,
        title: <?= json_encode($data['title']) ?>,
        text: <?= json_encode($data['text']) ?>,
        confirmButtonText: 'OK'
      });
    </script>
  <?php endif; ?>


</body>

</html>