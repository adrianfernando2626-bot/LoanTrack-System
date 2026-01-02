<?php

use classes\Collections\CollectionContr;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve and sanitize form data
    $loan_id = intval($_POST['loan_id'] ?? 0);
    $week = intval($_POST['week'] ?? 0);
    $collection_date = $_POST['collection_date'] ?? '';
    $amount_collected = floatval($_POST['amount_collected'] ?? 0);

    // Include necessary classes
    require 'Autoloader.inc.php';
    $borrower = new Collectioncontr(
        loan_id: $loan_id,
        week: $week,
        collection_date: $collection_date,
        amount_collected: $amount_collected
    );
    $borrower->InsertCollection();
    header("Location: ../index.php?error=none");
    exit();
}
