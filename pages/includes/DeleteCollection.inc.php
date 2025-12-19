<?php

if (isset($_GET['id'])) {
    $collection_id = $_GET['id'];
    include '../classes/Dbh.classes.php';
    include '../classes/Collection.classes.php';
    include '../classes/Collection.cltr.php';
    $collection = new CollectionContr(null, null, null, null, null, $collection_id);

    //Get data collection from db
    $collection_print = $collection->getCollection();

    // Get amount and loan_id before deleting
    if ($collection) {
        $loan_id = $collection_print['loan_id'];
        $amount = $collection_print['amount_collected'];

        // Delete collection
        $collection_delete = new CollectionContr($loan_id, null, null, null, $amount, $collection_id);
        $collection_delete->deleteCollection();
        header("Location: ../index.php?error=nonetodelete");
        exit;
    }
}
