<?php

namespace classes\SweetAlert;

class SweetAlert
{
    private $notificationMsg;

    public function __construct($notificationMsg)
    {
        $this->notificationMsg = $notificationMsg;
    }

    public function setSweetAlert()
    {
        $map = [
            'stmtfailed' => [
                'title' => 'Preparation Statement Error',
                'icon'  => 'error',
                'text'  => 'There seems to be a problem with the database query'
            ],
            'weeklyamountexceeded' => [
                'title' => 'Amount Collected',
                'icon'  => 'warning',
                'text'  => 'Your inserted amount exceeds the weekly collection'
            ],
            'rangeofweek' => [
                'title' => 'Week Number',
                'icon'  => 'warning',
                'text'  => 'Invalid week number for this loan'
            ],
            'emptyinputs' => [
                'title' => 'Empty Inputs',
                'icon'  => 'error',
                'text'  => 'Please fill all the requirements'
            ],
            'usernametaken' => [
                'title' => 'Name Taken',
                'icon'  => 'warning',
                'text'  => 'Username is already taken'
            ],
            'success_update' => [
                'title' => 'Update Successful',
                'icon'  => 'success',
                'text'  => 'Collection has been successfully updated'
            ],
            'delete_failed' => [
                'title' => 'Delete Failed',
                'icon'  => 'error',
                'text'  => 'Error occurred while deleting'
            ],
            'nocollectionfound' => [
                'title' => 'Collection Not Found',
                'icon'  => 'error',
                'text'  => 'No collection found with the provided ID'
            ],
        ];

        return $map[$this->notificationMsg] ?? null;
    }
}
