<?php

// Prepare Data
$id = $_GET['id'];
session_start();
$_SESSION['id'] = $id;
require '../includes/Autoloader.inc.php';
$borrower = new BorrowerContr(null, null, null, null, $id);

// Update Loan and Borrower Table

$borrower_result = $borrower->getBorrower();

require 'views/edit-borrower.view.php';
