<?php

use classes\Collections\Collectioncontr;
// Prepare Data
$id = $_GET['id'];
include 'includes/Autoloader.inc.php';
$collection = new Collectioncontr(collection_id: $id);

//Get data collection from db
$collection_print = $collection->getCollection();

// Includes File not needed because of the data that can be obtained from the get collection() Object
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_amount = floatval($_POST['amount_collected']);
    $collection_dates = $_POST['collection_date'];
    $old_amount = floatval($collection_print['amount_collected']);
    $loan_id = $collection_print['loan_id'];

    // Update collection
    $collection_update = new Collectioncontr(
        loan_id: $loan_id,
        collection_date: $collection_dates,
        amount_collected: $new_amount,
        old_amount_collected: $old_amount,
        collection_id: $id
    );
    $collection_update->UpdateCollectionLoan();

    header("Location: index.php?msg=success_update");
    exit;
}

require 'views/edit-collection.view.php';
