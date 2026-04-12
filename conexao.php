<?php
$host    = 'localhost';
$dbname  = 'academia_jiujitsu';
$usuario = 'root'; 
$senha   = '';     


$conn = mysqli_connect("localhost", "root", "", "academia_jiujitsu");

if (!$conn) {
    die("Erro na conexão");
}
?>
