<?php

class Dbh {
    private $servername;
    private $username;
    private $password;
    private $dbname;

    protected function connect() {
        $this->servername = 'localhost';
        $this->username   = 'root';
        $this->password   = 'khaledmysql900';
        $this->dbname     = 'demos';

        $conn = new mysqli(
            $this->servername,
            $this->username,
            $this->password,
            $this->dbname
        );

        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit();
        }

        return $conn;
    }
}

?>