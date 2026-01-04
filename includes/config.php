<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "loja_desporto";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Falha na ligação: " . mysqli_connect_error());
}

// Iniciar sessão para podermos usar o login em todo o site
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>