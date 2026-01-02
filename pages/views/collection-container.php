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