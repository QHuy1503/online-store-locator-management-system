<?php

class Database {
    const HOST = 'localhost';
    const USER = 'root';
    const PASS = 'mysql';
    const DB_NAME = 'detaihtttdl';

    private $connect;

    public function connect(){
        $connect = mysqli_connect(self::HOST, self::USER, self::PASS, self::DB_NAME);
        mysqli_set_charset($connect, "utf8");
        if (mysqli_connect_errno() == 0) {
            return $connect;
        }
        return false;
    }
}