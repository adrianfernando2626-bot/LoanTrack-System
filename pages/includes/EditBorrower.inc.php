<?php

use classes\Borrowers\BorrowerContr;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prepare Data
    session_start();
    $id = $_SESSION['id'];
    $name = $_POST['name'] ?? '';
    $terms = $_POST['terms'] ?? 0;
    $loan_date = $_POST['loan_date'] ?? '';
    $original_amount = floatval($_POST['amount']) ?? 0;


    // Instantiate Borrower Class
    require 'Autoloader.inc.php';
    $borrower = new BorrowerContr(
        name: $name,
        original_amount: $original_amount,
        terms: $terms,
        loan_date: $loan_date,
        borrower_id: $id
    );
    $borrower->UpdateBorrowerLoans();
    header("Location: ../index.php?error=nonetoupdate");
    exit();
}
