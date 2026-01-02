<?php

namespace classes\Borrowers;

use classes\Dbs\Dbh;
use DateTime;

class Borrower extends Dbh
{
    //  Setting Borrower
    protected function setBorrower($name)
    {
        $stmt = $this->connect()->prepare("INSERT INTO borrowers (name) VALUES (?)");

        if ($stmt->execute([$name])) {
            $borrower_id = $this->connect()->lastInsertId();
            return $borrower_id;
        } else {
            $stmt = null;
            header("Location: ../index.php?error=stmt_failed");
            exit;
        }
    }
    //  Setting Loans
    protected function setLoans($borrower_id, $original_amount, $terms, $loan_date)
    {
        $interest = 0;
        $i = 1;
        // Getting Interest by the number of Weeks
        for ($i = 1; $i <= $terms; $i++) {
            $interest += $original_amount * 0.025;
        }

        // Getting Due Date
        $total_days = $terms * 7;
        $loan_date_obj = new DateTime($loan_date);
        $loan_date_obj->modify("+$total_days days");
        $due_date = $loan_date_obj->format('Y-m-d');

        // Getting Total Amount and Weekly Amount
        $total_loan_amount = $original_amount + $interest;
        $weekly_due_amount = $total_loan_amount / $terms;

        //Prepared Statement
        $stmt = $this->connect()->prepare("INSERT INTO loans(borrower_id, loan_amount, interest, total_amount, loan_balance, loan_date, due_date, weekly_due_amount, terms) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        //Checking Statement
        if (!$stmt->execute([$borrower_id, $original_amount, $interest, $total_loan_amount, $total_loan_amount, $loan_date, $due_date, $weekly_due_amount, $terms])) {
            $stmt = null;
            header("Location: ../index.php?error=stmt_failed");
            exit;
        }
    }

    protected function checkBorrowerName($name)
    {
        //Prepared Statement
        $stmt = $this->connect()->prepare("SELECT name from borrowers WHERE name = ?");

        //Checking Statement
        if (!$stmt->execute([$name])) {
            $stmt = null;
            header("Location: ../index.php?error=stmtfailed");
            exit;
        }
        if ($stmt->rowCount() > 0) {
            return false;
        }
        return true;
    }
    //Update Name
    protected function updateBorrower($name, $borrower_id)
    {
        $stmt = $this->connect()->prepare("UPDATE borrowers SET name=? WHERE borrower_id=?");

        if (!$stmt->execute([$name, $borrower_id])) {
            $stmt = null;
            header("Location: ../index.php?error=stmt_failed");
            exit;
        }
    }
    //Update Loans
    protected function updateLoan($borrower_id, $original_amount, $terms, $loan_date)
    {
        $interest = 0;
        $i = 1;
        // Getting Interest by the number of Weeks
        for ($i = 1; $i <= $terms; $i++) {
            $interest += $original_amount * 0.025;
        }

        // Getting Due Date
        $total_days = $terms * 7;
        $loan_date_obj = new DateTime($loan_date);
        $loan_date_obj->modify("+$total_days days");
        $due_date = $loan_date_obj->format('Y-m-d');

        // Getting Total Amount and Weekly Amount
        $total_loan_amount = $original_amount + $interest;
        $weekly_due_amount = $total_loan_amount / $terms;

        //Prepared Statement for Updating Loan
        $stmt = $this->connect()->prepare("UPDATE loans SET loan_amount=?, loan_date=?, terms=?, interest=?, total_amount=?, loan_balance =?, weekly_due_amount=? WHERE borrower_id=?");

        //Checking Statement
        if (!$stmt->execute([$original_amount, $loan_date, $terms, $interest, $total_loan_amount, $total_loan_amount, $weekly_due_amount, $borrower_id])) {
            $stmt = null;
            header("Location: ../index.php?error=stmt_failed");
            exit;
        }
    }
    //Check Borrower ID
    protected function checkBorrowersId($borrower_id)
    {
        //Prepared Statement
        $stmt = $this->connect()->prepare("SELECT b.*, l.* FROM borrowers b JOIN loans l ON b.borrower_id = l.borrower_id WHERE b.borrower_id = ?");

        //Checking Statement
        if (!$stmt->execute([$borrower_id])) {
            $stmt = null;
            header("Location: ../index.php?error=stmtfailed");
            exit;
        }
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        } else {
            return false;
        }
    }

    // Delete  Loans
    protected function deleteLoan($borrower_id)
    {
        $stmt = $this->connect()->prepare(
            "DELETE FROM loans WHERE borrower_id = ?"
        );
        return $stmt->execute([$borrower_id]);
    }
    // Delete Borrower
    protected function deleteBorrower($borrower_id)
    {
        $stmt = $this->connect()->prepare(
            "DELETE FROM borrowers WHERE borrower_id = ?"
        );
        return $stmt->execute([$borrower_id]);
    }
}
