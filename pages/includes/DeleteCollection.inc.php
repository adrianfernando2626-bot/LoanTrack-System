<?php

use classes\Collections\CollectionContr;

if (isset($_GET['id'])) {
    $collection_id = $_GET['id'];
    require 'includes/Autoloader.inc.php';
    $collection = new Collectioncontr(collection_id: $collection_id);

    //Get data collection from db
    $collection_print = $collection->getCollection();

    // Get amount and loan_id before deleting
    if ($collection) {
        $loan_id = $collection_print['loan_id'];
        $amount = $collection_print['amount_collected'];

        // Delete collection
        $collection_delete = new Collectioncontr(
            loan_id: $loan_id,
            old_amount_collected: $amount,
            collection_id: $collection_id
        );
        $collection_delete->deleteCollection();
        header("Location: ../index.php?error=nonetodelete");
        exit;
    }
}
