<?php
namespace App\Database;
use PDO;
class Connection
{
    private $hostname = "localhost";
    private $user = "root";
    private $pass = "";
    private $database = "medicine";

    protected function connect()
    {
        $dsn = 'mysql:host=' . $this->hostname . '; dbname=' . $this->database;
        $pdo = new PDO($dsn, $this->user, $this->pass);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    }
}