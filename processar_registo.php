<?php
include('includes/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    // Encriptar a password para segurança (o hash que viste no teu SQL)
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilizadores (nome, email, password, tipo) VALUES ('$nome', '$email', '$password', 'normal')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php?registo=sucesso");
    } else {
        echo "Erro ao registar: " . mysqli_error($conn);
    }
}
?>