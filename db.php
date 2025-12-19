<?php
// db.php - Database connection and helper functions

$host = 'localhost';
$db   = 'baby';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Fetch all borrowers
function getBorrowers($pdo)
{
    $sql = "SELECT b.*, l.loan_amount, l.loan_date, l.loan_balance, l.interest, l.total_amount, l.weekly_due_amount, l.terms, l.due_date
          FROM borrowers b
          JOIN loans l ON b.borrower_id = l.borrower_id";
    return $pdo->query($sql)->fetchAll();
}

// Fetch all collections with borrower names
function getCollections($pdo)
{
    $sql = "SELECT c.*, b.name AS borrower_name
          FROM collections c
          JOIN loans l ON c.loan_id = l.loan_id
          JOIN borrowers b ON l.borrower_id = b.borrower_id
          ORDER BY b.name & c.collection_week ASC";
    return $pdo->query($sql)->fetchAll();
}
