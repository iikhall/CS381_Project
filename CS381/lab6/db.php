<?php
class DB {
    private $servername = "localhost";
    private $username = "root";
    private $password = ""; 
    private $dbname = "student_db";  
    
    function __construct() {
        try{
            $this->conn = new PDO("mysql:host=$this->servername;dbname=$this->dbname", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }


    frunction close(){
        $this->conn->close();
    }
    
}