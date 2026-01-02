<?php

namespace classes\Display;

use classes\Dbs\Dbh;

class DisplayData extends Dbh
{

    //Get all Data from Borrower table
    private function displayBorrowerLoansObject()
    {
        //Prepared Statement
        $stmt = $this->connect()->prepare("SELECT * FROM AllBorrowerLoans ORDER BY borrower_id DESC");

        //Checking Statement
        if (!$stmt->execute()) {
            $stmt = null;
            header("Location: ../index.php?error=stmtfailed");
            exit;
        }

        return $stmt->fetchAll();
    }

    //Get all Data from Collection table
    private function displayCollectionObject()
    {
        //Prepared Statement
        $stmt = $this->connect()->prepare("SELECT * FROM collections ORDER BY collection_id DESC");

        //Checking Statement
        if (!$stmt->execute()) {
            $stmt = null;
            header("Location: ../index.php?error=stmtfailed");
            exit;
        }
        return $stmt->fetchAll();
    }

    //Display BorrowerLoans
    public function displayBorrowerLoans()
    {
        return $this->displayBorrowerLoansObject();
    }

    //Display Collections
    public function displayCollection()
    {
        return $this->displayCollectionObject();
    }
}
