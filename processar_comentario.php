<?php
include('includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $utilizador_id = $_SESSION['user_id'];
    $produto_id = mysqli_real_escape_string($conn, $_POST['produto_id']);
    $comentario = mysqli_real_escape_string($conn, $_POST['comentario']);

    $sql = "INSERT INTO comentarios (produto_id, utilizador_id, comentario) 
            VALUES ('$produto_id', '$utilizador_id', '$comentario')";

    if (mysqli_query($conn, $sql)) {
        // Volta para a página anterior
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        echo "Erro: " . mysqli_error($conn);
    }
} else {
    header("Location: login.php");
}
?>