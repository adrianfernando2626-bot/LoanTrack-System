<?php
// Prepare Data
$id = $_GET['id'];
include '../classes/Dbh.classes.php';
include '../classes/Collection.classes.php';
include '../classes/Collection.cltr.php';
$collection = new CollectionContr(null, null, null, null, null, $id);

//Get data collection from db
$collection_print = $collection->getCollection();

// Includes File not needed because of the data that can be obtained from the get collection() Object
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_amount = floatval($_POST['amount_collected']);
    $collection_dates = $_POST['collection_date'];
    $old_amount = floatval($collection_print['amount_collected']);
    $loan_id = $collection_print['loan_id'];

    // Update collection
    $collection_update = new CollectionContr($loan_id, null, $collection_dates, $new_amount, $old_amount, $id);
    $collection_update->UpdateCollectionLoan();

    header("Location: ../index.php?error=none");
    exit;
}
?>
<!-- Edit form -->
<!DOCTYPE html>
<html>

<head>
    <title>Edit Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container my-5">
        <div class="card mx-auto shadow" style="max-width: 500px;">
            <div class="card-body">
                <h4 class="card-title mb-3">Edit Collection Amount</h4>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">New Collected Amount</label>
                        <input type="number" step="0.01" name="amount_collected" class="form-control" value="<?= htmlspecialchars($collection_print['amount_collected']) ?>" required>

                        <label class="form-label">Collection Date</label>
                        <input type="date" name="collection_date" class="form-control" value="<?= htmlspecialchars($collection_print['collection_date']) ?>" required>

                    </div>
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>