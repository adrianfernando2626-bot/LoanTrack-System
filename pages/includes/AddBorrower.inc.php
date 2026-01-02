<?php

use classes\Borrowers\BorrowerContr;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Grabbing the Data
    $name = $_POST['name'] ?? '';
    $terms = $_POST['terms'] ?? 0;
    $loan_date = $_POST['loan_date'] ?? '';
    $original_amount = floatval($_POST['amount']);
    try {
        require 'Autoloader.inc.php';
        //Insert the borrower data
        $borrower = new BorrowerContr(
            name: $name,
            original_amount: $original_amount,
            terms: $terms,
            loan_date: $loan_date
        );
        $borrower->InsertBorrowerLoans();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    header("Location: ../index.php?error=none");
    exit();
}
