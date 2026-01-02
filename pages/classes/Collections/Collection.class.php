<?php

namespace classes\Collections;

use classes\Dbs\Dbh;


class Collection extends Dbh
{
    //  Setting Collection
    protected function setCollection($loan_id, $week, $collection_date, $amount_collected)
    {
        $stmt = $this->connect()->prepare("INSERT INTO collections (loan_id, collection_week, collection_date, amount_collected) VALUES ( ?, ?, ?, ?)");

        if (!$stmt->execute([$loan_id, $week, $collection_date, $amount_collected])) {
            return false;
        }
        return true;
    }

    //Check Collection ID
    protected function checkCollectionId($collection_id)
    {
        //Prepared Statement
        $stmt = $this->connect()->prepare("SELECT * FROM AllCollectionLoan WHERE collection_id = ?");

        //Checking Statement
        if (!$stmt->execute([$collection_id])) {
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

    //Update Collection
    protected function updateCollection($collection_id, $collection_date, $amount_collected)
    {
        //Prepared Statement for Updating Collection
        $stmt = $this->connect()->prepare("UPDATE collections SET amount_collected = ?, collection_date=? WHERE collection_id = ?");

        //Checking Statement
        if (!$stmt->execute([$amount_collected, $collection_date, $collection_id])) {
            return false;
        }
        return true;
    }

    //Update Loan
    protected function CollectionUpdateLoanBalance($loan_id, $amount_collected, $old_amount_collected)
    {
        $difference =  $old_amount_collected - $amount_collected; // positive = refunding, negative = collecting more
        // For Delete and Insert
        if (!empty($old_amount_collected)) {
            $stmt = $this->connect()->prepare("UPDATE loans SET loan_balance = loan_balance + ? WHERE loan_id = ?");
        } else {
            //For Update
            $stmt = $this->connect()->prepare("UPDATE loans SET loan_balance = loan_balance - ? WHERE loan_id = ?");
        }
        // Adjust loan balance

        $stmt = $this->connect()->prepare("UPDATE loans SET loan_balance = loan_balance + ? WHERE loan_id = ?");

        if (!$stmt->execute([$difference, $loan_id])) {
            return false;
        }
        return true;
    }

    protected function deleteCollectionObject($collection_id)
    {
        // Preparing Statement
        $stmt = $this->connect()->prepare("DELETE FROM collections WHERE collection_id = ?");

        if (!$stmt->execute([$collection_id])) {
            return false;
        }
        return true;
    }

    //Check Loan ID
    protected function checkLoanId($loan_id)
    {
        //Prepared Statement
        $stmt = $this->connect()->prepare("SELECT * FROM loans WHERE loan_id = ?");

        //Checking Statement
        if (!$stmt->execute([$loan_id])) {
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
}
