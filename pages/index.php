<?php
require 'functions/functions.php';
require 'includes/Autoloader.inc.php';

use classes\SweetAlert\SweetAlert;
use classes\Display\DisplayData;



$displayclass = new DisplayData();
//Get data collection from db
$displayBorrowerLoans = $displayclass->displayBorrowerLoans();

//Get data collection from db
$displayCollection = $displayclass->displayCollection();
$disabled_button = null;


require_once 'views/partials/header.php';
?>

<body class="bg-light">

  <div class="container py-5">

    <?php require 'views/partials/banner.php'; ?>

    <div class="row justify-content-center g-5">

      <!-- Add Borrower Form -->
      <?php require 'views/borrower-container.php'; ?>

      <!-- Add Collection Form -->
      <?php require 'views/collection-container.php'; ?>
    </div>
  </div>
  <!-- Borrowers Display -->
  <?php require 'views/borrower-display.php'; ?>

  <!-- Table of Weekly Collections Per Borrower -->
  <?php require 'views/collection-display.php'; ?>

  <?php


  $msg = $_GET['msg'] ?? null;

  $alert = new SweetAlert($msg);
  $data = $alert->setSweetAlert();

  if ($data):
  ?>
    <script>
      Swal.fire({
        icon: <?= json_encode($data['icon']) ?>,
        title: <?= json_encode($data['title']) ?>,
        text: <?= json_encode($data['text']) ?>,
        confirmButtonText: 'OK'
      });
    </script>
  <?php endif; ?>


</body>

</html>