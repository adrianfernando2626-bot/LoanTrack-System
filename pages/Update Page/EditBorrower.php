<?php
// Prepare Data
$id = $_GET['id'];
session_start();
$_SESSION['id'] = $id;
include '../classes/Dbh.classes.php';
include '../classes/Borrower.classes.php';
include '../classes/Borrower.cltr.php';
$borrower = new BorrowerContr(null, null, null, null, $id);

// Update Loan and Borrower Table

$borrower_result = $borrower->getBorrower();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<body class="bg-light">

    <div class="container my-5">
        <div class="card mx-auto shadow" style="max-width: 500px;">
            <div class="card-body">
                <h4 class="card-title mb-3">Edit Borrower</h4>
                <form method="post" action="../includes/EditBorrower.inc.php">
                    <div class="mb-3">
                        <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($borrower_result['name']) ?>" required /></label><br><br>
                        <label>Loan Amount: <input type="number" name="amount" value="<?= htmlspecialchars($borrower_result['loan_amount']) ?>" required /></label><br><br>
                        <label>Loan Date: <input type="date" name="loan_date" value="<?= $borrower_result['loan_date'] ?>" required /></label><br><br>
                        <label>Terms: <input type="number" name="terms" value="<?= htmlspecialchars($borrower_result['terms']) ?>" required /></label><br><br>
                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="../index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>