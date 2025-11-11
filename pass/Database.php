<?php
require_once 'config.php';

class Database
{
    private $host = server;
    private $user = user;
    private $pass = password;
    private $dbname = database;
    protected $conn;
    public function __construct()
    {
        $this->connect();
    }

    private function connect()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );
        if ($this->conn->connect_error) {
            die('Database connection failed to establish ' . $this->conn->connect_error);
        }
    }
    public function getConnection()
    {
        return $this->conn;
    }
}
