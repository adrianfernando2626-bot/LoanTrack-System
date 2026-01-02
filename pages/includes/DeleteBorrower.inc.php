<?php

use classes\Borrowers\BorrowerContr;
// Prepare Data
$id = $_GET['id'];

// Instantiate Borrower Class
require 'includes/Autoloader.inc.php';
$borrower = new BorrowerContr(borrower_id: $id);
$borrower->DeleteBorrowerLoan();
header("Location: ../index.php?error=nonetoupdate");
exit();
