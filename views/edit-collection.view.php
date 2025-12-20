<?php
require '../includes/Autoloader.inc.php';
require '../editcollection.php';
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