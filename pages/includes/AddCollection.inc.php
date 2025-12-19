<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loan_id = intval($_POST['loan_id'] ?? 0);
    $week = intval($_POST['week'] ?? 0);
    $collection_date = $_POST['collection_date'] ?? '';
    $amount_collected = floatval($_POST['amount_collected'] ?? 0);

    include '../classes/Dbh.classes.php';
    include '../classes/Collection.classes.php';
    include '../classes/Collection.cltr.php';
    $borrower = new CollectionContr($loan_id, $week, $collection_date, $amount_collected, null, null);
    $borrower->InsertCollection();
    header("Location: ../index.php?error=none");
    exit();
}
