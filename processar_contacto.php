<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura os dados do formulário
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $assunto = htmlspecialchars($_POST['assunto']);
    $mensagem = htmlspecialchars($_POST['mensagem']);

    // Aqui, num cenário real, enviarias um email ou gravarias na Base de Dados.
    // Por agora, vamos apenas simular que funcionou e redirecionar de volta.
    
    // Redireciona com um parâmetro de sucesso
    header("Location: contacto.php?status=sucesso");
    exit();
} else {
    // Se tentarem aceder ao ficheiro diretamente, mandamos para o index
    header("Location: index.php");
    exit();
}
?>