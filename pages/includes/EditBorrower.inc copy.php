<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prepare Data
    session_start();
    $id = $_SESSION['id'];
    $name = $_POST['name'] ?? '';
    $terms = $_POST['terms'] ?? 0;
    $loan_date = $_POST['loan_date'] ?? '';
    $original_amount = floatval($_POST['amount']) ?? 0;


    // Instantiate Borrower Class
    include '../classes/Dbh.classes.php';
    include '../classes/Borrower.classes.php';
    include '../classes/Borrower.cltr.php';
    $borrower = new BorrowerContr($name, $original_amount, $terms, $loan_date, $id);
    $borrower->UpdateBorrowerLoans();
    header("Location: ../index.php?error=nonetoupdate");
    exit();
}
