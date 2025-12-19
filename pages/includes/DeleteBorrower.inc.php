<?php

// Prepare Data
$id = $_GET['id'];

// Instantiate Borrower Class
include '../classes/Dbh.classes.php';
include '../classes/Borrower.classes.php';
include '../classes/Borrower.cltr.php';
$borrower = new BorrowerContr(null, null, null, null, $id);
$borrower->DeleteBorrowerLoan();
header("Location: ../index.php?error=nonetoupdate");
exit();
