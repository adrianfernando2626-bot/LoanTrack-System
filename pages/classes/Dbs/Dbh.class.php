<?php

namespace classes\Dbs;

use PDO;

class Dbh
{
    //Db Connection
    protected $conn;

    protected function connect()
    {
        if ($this->conn === null) {
            $this->conn = new PDO("mysql:host=localhost;dbname=baby", "root", "");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return $this->conn;
    }
}
