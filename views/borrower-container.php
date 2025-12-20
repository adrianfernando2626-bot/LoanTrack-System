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