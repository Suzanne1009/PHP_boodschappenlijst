<?php

class Database {
    public $connection;
    public function __construct() //gelijk bij gebruik van class wordt dit gedaan
    {
        $dsn = "mysql:host=localhost;port=3306;dbname=groceries_suzanne;charset=utf8mb4";

        $this -> connection = new PDO($dsn, "root", "root");
    }
    public function query($query) 
    {

        $statement = $this->connection->prepare($query);
        $statement->execute();

        return $statement;
    }
}

//nog parameters toevoegen van database credentials in construct(), zie filmpje 19