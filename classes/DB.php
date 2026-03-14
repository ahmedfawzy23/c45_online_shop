<?php

namespace Classes;

use PDO;
use PDOException;

class DB
{
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "online_shop";

    protected $conn;

    public function __construct()
    {
        try {
            $this->conn = new PDO("mysql:host=$this->servername;dbname=$this->dbname", $this->username, $this->password);
            // set the PDO error mode to exception
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
        }
    }
}
