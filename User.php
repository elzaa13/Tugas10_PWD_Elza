<?php
class User {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function login($username, $password) {
        $query = "SELECT * FROM users 
                  WHERE username='$username' 
                  AND password='$password'";
        return $this->db->query($query);
    }
}
?>