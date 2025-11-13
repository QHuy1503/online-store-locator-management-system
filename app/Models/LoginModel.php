<?php

class LoginModel extends Database {
    protected $connect;
 
    public function __construct(){
        $this->connect = $this->connect();
    }

    public function login($username, $password) {
        $sql = "SELECT * FROM taikhoan WHERE Username = ? and Password = ?";
        $stmt = $this->connect->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            return $row;
        } 
        return false;
    }

}