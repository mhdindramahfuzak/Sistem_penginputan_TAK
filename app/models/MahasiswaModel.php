<?php
require_once "core/database.php";

class MahasiswaModel extends database{
    private $db;

    function __construct()
    {
        $this->db = new database();
    } 

}
?>