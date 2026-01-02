<?php

use classes\Borrowers\BorrowerContr;
// Prepare Data
$id = $_GET['id'];
session_start();
$_SESSION['id'] = $id;
require 'includes/Autoloader.inc.php';
$borrower = new BorrowerContr(borrower_id: $id);

// Update Loan and Borrower Table

$borrower_result = $borrower->getBorrower();


require 'views/edit-borrower.view.php';
