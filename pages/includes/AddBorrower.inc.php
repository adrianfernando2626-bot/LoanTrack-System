<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Grabbing the Data
    $name = $_POST['name'] ?? '';
    $terms = $_POST['terms'] ?? 0;
    $loan_date = $_POST['loan_date'] ?? '';
    $original_amount = floatval($_POST['amount']);

    // Instantiate Borrower Class
    include '../classes/Dbh.classes.php';
    include '../classes/Borrower.classes.php';
    include '../classes/Borrower.cltr.php';
    $borrower = new BorrowerContr($name, $original_amount, $terms, $loan_date, null);
    $borrower->InsertBorrowerLoans();

    header("Location: ../index.php?error=none");
    exit();
}
