<?php

namespace classes\Collections;

use classes\Collections\Collection;

class Collectioncontr extends Collection
{

    // Properties / Fields 
    private $loan_id;
    private $week;
    private $collection_date;
    private $amount_collected;
    private $old_amount_collected;
    private $collection_id;

    // Constructor
    public function __construct(
        ?string $loan_id = null,
        ?float $week = null,
        ?string $collection_date = null,
        ?string $amount_collected = null,
        ?int $old_amount_collected = null,
        ?int $collection_id = null
    ) {
        $this->loan_id = $loan_id;
        $this->week = $week;
        $this->collection_date = $collection_date;
        $this->amount_collected = $amount_collected;
        $this->old_amount_collected = $old_amount_collected;
        $this->collection_id = $collection_id;
    }
    public function InsertCollection()
    {
        if ($this->checkCollectedAmount() == false) {
            header("Location: ../index.php?msg=weeklyamountexceeded");
            exit;
        }
        if ($this->checkWeekNumber() != true) {
            header("Location: ../index.php?msg=rangeofweek");
            exit;
        }
        if ($this->EmptyInputs() == false) {
            //Check Empty Inputs
            header("Location: ../index.php?msg=emptyinputs");
            exit;
        }
        $this->setCollection($this->loan_id, $this->week, $this->collection_date, $this->amount_collected);
        $this->CollectionUpdateLoanBalance($this->loan_id, $this->amount_collected, null);
    }
    //Check Week Number
    private function checkWeekNumber()
    {
        if ($this->week >= 1 && $this->week <= 8) {
            return true;
        }
    }

    //Get Collection
    public function getCollection()
    {
        if ($this->checkCollectionId($this->collection_id) == false) {
            //Check Empty Inputs
            header("Location: index.php?msg=nocollectionfound");
            exit;
        }
        return $this->checkCollectionId($this->collection_id);
    }
    //Check Empty Inputs
    private function EmptyInputs()
    {
        if (
            empty($this->loan_id) ||
            empty($this->week) ||
            empty($this->collection_date) ||
            empty($this->amount_collected)
        ) {
            return false;
        }
        return true;
    }
    //Update Collection and Loan Balance if the Collection Amount was Updated
    public function UpdateCollectionLoan()
    {
        if ($this->checkCollectedAmount() == false) {
            header("Location: index.php?msg=weeklyamountexceeded");
            exit;
        }
        if (
            !$this->updateCollection($this->collection_id, $this->collection_date, $this->amount_collected) ||
            !$this->CollectionUpdateLoanBalance($this->loan_id, $this->amount_collected, $this->old_amount_collected)
        ) {
            //Update Failed
            header("Location: index.php?msg=failed_update");
            exit;
        }
    }

    public function deleteCollection()
    {
        if (
            !$this->CollectionUpdateLoanBalance($this->loan_id, null, $this->old_amount_collected,) ||
            !$this->deleteCollectionObject($this->collection_id)
        ) {
            header("Location: index.php?msg=failed_delete");
            exit;
        }
    }

    //Check Collected Amount do not exceed to the weekly amount of the loan
    private function checkCollectedAmount()
    {
        //Get weekly amount from db
        $collected_amount = $this->checkLoanId($this->loan_id);
        $weekly_amount = $collected_amount['weekly_due_amount'];

        if (trim($weekly_amount) < trim($this->amount_collected)) {
            return false;
        }
        return true;
    }
}
