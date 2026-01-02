<?php
session_start();
define('DB_HOST','mysql:host=127.0.0.1;dbname=duan1;charset=utf8');
define('DB_USER','root');
define('DB_PASS','');

class database{
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $connect;

    public function __construct(){
        try {
            $this->connect = new PDO($this->host, $this->user, $this->pass);
            $this->connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connect->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Log the error or handle it appropriately
            // For development, you might echo it. In production, log to a file.
            error_log("Connection failed: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }

    //$sql truyen cau lenh truy van, $params la mang cac tham so cho prepared statement
    public function select($sql, $params = []){
        $stmt = $this->connect->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function execute($sql, $params = []){
        $stmt = $this->connect->prepare($sql);
        return $stmt->execute($params); // Return true on success, false on failure
    }
}