<?php
if (file_exists('../index.php')) {
    include_once('../index.php');
}
$db_server = "localhost";
$db_user =  "root";
$db_pass = "";
$db_name = "baby";
global $db_connection;

$db_connection = mysqli_connect($db_server, $db_user, $db_pass,) or die('Failed to connect');
$db = mysqli_select_db($db_connection, $db_name);

function GetValue($sql_query)
{
    global $db_connection;
    $result = mysqli_query($db_connection, $sql_query);

    if (!$result) {
        die("Database query failed: " . mysqli_error($db_connection));
    }
    if ($row = mysqli_fetch_array($result)) {
        return $row[0];
    } else {
        return null;
    }
}

function isDBtableExist($db_name, $table)
{
    return GetValue("SELECT COUNT(*) 
    FROM information_schema.tables
    WHERE table_schema = '" . $db_name . "'
     AND table_name = '" . $table . "' 
     LIMIT 1;") + 0;
}

if (!isDBtableExist($db_name, 'Borrower')) {
    mysqli_query($db_connection, 'CREATE TABLE Borrowers(
    borrower_id int(255) not null auto_increment,
    name varchar(30) not null,
    primary key(borrower_id ));');
}
if (!isDBtableExist($db_name, 'Loan')) {
    mysqli_query($db_connection, 'CREATE TABLE Loans(
    loan_id int(255) not null auto_increment,
    loan_date date not null,
    total_amount decimal(6,2) not null,
    weekly_due_amount decimal(6,2) not null,
    primary key(loan_id))');
}

if (!isDBtableExist($db_name, 'Collection')) {
    mysqli_query($db_connection, 'CREATE TABLE Collections(
    collection_id  int(255) not null auto_increment,
    loan_id int(30) not null,
    collection_week int(30) not null,
    collection_date date not null,
    due_date date not null,
    amount_collected decimal(6,2) not null,
    primary key(collection_id))');
}
