<?php

class DbConnect
{

    private $con;
    public function __construct()
    {}


    public function connect()
    {
        include_once dirname(__FILE__) . '/constants.php';

        $this->con = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

        if ($this->con->connect_error) {
           die("Database connection failed: " . $this->con->connect_error);
       } 

        return $this->con;
    }

}
