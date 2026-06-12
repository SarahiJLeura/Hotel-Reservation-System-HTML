<?php

class Conexion
{
    //attributes
    private $host;
    private $db;
    private $user;
    private $pass;
    private $charset;

    //construct
    public function __construct(){
        $this->host = 'localhost';
        $this->db='hotel_reservaciones';
        $this->user='USERNAME'; // Reemplaza con tu nombre de usuario de la base de datos
        $this->pass='PASSWORD'; // Reemplaza con tu contraseña de la base de datos
        $this->charset='utf8';
    }

    //conectar a database
    public function conectar(){
        $com = "mysql:host=".$this->host.";dbname=".$this->db.";charset=".$this->charset;
        $enlace = new PDO($com, $this->user, $this->pass);
        //print_r($enlace); 
        return $enlace;
    }

}

?>