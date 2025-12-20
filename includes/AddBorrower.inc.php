<?php
var_dump(class_exists('BorrowerContr'));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Grabbing the Data
    $name = $_POST['name'] ?? '';
    $terms = $_POST['terms'] ?? 0;
    $loan_date = $_POST['loan_date'] ?? '';
    $original_amount = floatval($_POST['amount']);
    try {
        require '../includes/Autoloader.inc.php';
        $borrower = new BorrowerContr($name, $original_amount, $terms, $loan_date, null);
        $borrower->InsertBorrowerLoans();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }


    header("Location: ../index.php?error=none");
    exit();
}
