<?php
class Database {
    private $host = "localhost";
    private $db_name = "ultimate_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = mysqli_connect($this->host, $this->username, $this->password, $this->db_name);
            if (!$this->conn) throw new Exception("Connection failed");
        } catch(Exception $e) {
            $conn_tmp = mysqli_connect($this->host, $this->username, $this->password);
            mysqli_query($conn_tmp, "CREATE DATABASE IF NOT EXISTS " . $this->db_name);
            mysqli_select_db($conn_tmp, $this->db_name);
            $sql = file_get_contents(__DIR__ . "/../SQL File/database.sql");
            mysqli_multi_query($conn_tmp, $sql);
            while(mysqli_next_result($conn_tmp)) {;}
            $this->conn = mysqli_connect($this->host, $this->username, $this->password, $this->db_name);
        }
        return $this->conn;
    }
}
?>