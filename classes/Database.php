<?php
    class Database {
        private $server_name = "localhost";
        private $username    = "root";
        private $password    = "root"; //"root" for MAMP users
        private $db_name     = "sales-oop"; 
        protected $conn;

        public function __construct(){
            mysqli_report(MYSQLI_REPORT_OFF); // tells mysqli to turn off automatic error reporting.
            $this->conn = new mysqli($this->server_name, $this->username, $this->password, $this->db_name);
            // $this->conn holds the connection to the database.

            #CHECK CONNECTION
            if ($this->conn->connect_error){
                die("Unable to coonect to the database: " . $this->conn->connect_error);
            }
        }
    }
?>