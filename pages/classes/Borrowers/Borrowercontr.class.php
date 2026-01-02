<?php

namespace classes\Borrowers;

use classes\Borrowers\Borrower;

class BorrowerContr extends Borrower
{
    // Properties / Fields 
    private $name;
    private $terms;
    private $loan_date;
    private $original_amount;
    private $borrower_id;

    // Constructor

    public function __construct(
        ?string $name = null,
        ?float $original_amount = null,
        ?float $terms = null,
        ?string $loan_date = null,
        ?int $borrower_id = null
    ) {
        $this->name = $name;
        $this->terms = $terms;
        $this->loan_date = $loan_date;
        $this->original_amount = $original_amount;
        $this->borrower_id = $borrower_id;
    }

    // Implement Insertion
    public function InsertBorrowerLoans()
    {
        if ($this->checkBorrowerName($this->name) == false) {
            //Check Empty Inputs
            header("Location: ../index.php?msg=usernametaken");
            exit;
        }
        if ($this->EmptyInputs() == false) {
            //Check Empty Inputs
            header("Location: ../index.php?msg=emptyinputs");
            exit;
        }
        $this->setLoans($this->setBorrower($this->name), $this->original_amount, $this->terms, $this->loan_date);
    }
    // Implement Update
    public function UpdateBorrowerLoans()
    {
        if ($this->EmptyInputs() == false) {
            //Check Empty Inputs
            header("Location: ../index.php?msg=emptyinputs");
            exit;
        }
        $this->updateLoan($this->borrower_id, $this->original_amount, $this->terms, $this->loan_date);
        $this->updateBorrower($this->name, $this->borrower_id);
    }
    //Delete Loan & Borrower
    public function DeleteBorrowerLoan()
    {
        if (
            !$this->deleteLoan($this->borrower_id) ||
            !$this->deleteBorrower($this->borrower_id)
        ) {

            header("Location: ../index.php?msg=delete_failed");
            exit;
        }

        header("Location: ../index.php?msg=deletedborrower");
        exit;
    }

    //Get Borrower
    public function getBorrower()
    {
        if ($this->checkBorrowersId($this->borrower_id) == false) {
            //Check Empty Inputs
            header("Location: index.php?msg=nousertoid");
            exit;
        }
        return $this->checkBorrowersId($this->borrower_id);
    }
    // Check any empty inputs 
    private function EmptyInputs()
    {
        if (
            empty($this->name) ||
            empty($this->terms) ||
            empty($this->loan_date) ||
            empty($this->original_amount)
        ) {
            return false;
        }
        return true;
    }
}
