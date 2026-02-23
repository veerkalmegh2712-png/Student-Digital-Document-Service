<?php

class Database
{
    private $host = "localhost";
    private $port = "5432";
    private $dbname = "college_portal";
    private $username = "postgres";
    private $password = "112006";

    private $conn;

    public function connect()
    {
        if ($this->conn)
        {
            return $this->conn;
        }

        try
        {
            $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname}";

            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            return $this->conn;
        }
        catch (PDOException $e)
        {
            die("Database connection failed: " . $e->getMessage());
        }
    }
}