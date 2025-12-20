<?php

// Prepare Data
$id = $_GET['id'];

// Instantiate Borrower Class
require 'includes/Autoloader.inc.php';
$borrower = new BorrowerContr(null, null, null, null, $id);
$borrower->DeleteBorrowerLoan();
header("Location: ../index.php?error=nonetoupdate");
exit();
