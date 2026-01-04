<?php 
include('includes/config.php');

// Segurança: Se não for admin, volta para o login
if (!isset($_SESSION['user_tipo']) || $_SESSION['user_tipo'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin | SportMax</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex">

    <aside class="w-64 min-h-screen bg-black text-white p-8">
        <h1 class="text-2xl font-black italic mb-10">ADMIN MAX</h1>
        <nav class="space-y-4">
            <a href="#" class="block text-blue-400 font-bold text-sm">PRODUTOS</a>
            <a href="#" class="block text-slate-400 hover:text-white text-sm">UTILIZADORES</a>
            <a href="logout.php" class="block text-red-400 pt-10 text-xs font-bold uppercase">Sair</a>
        </nav>
    </aside>

    <main class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold">Gestão de Inventário</h2>
            <button class="bg-black text-white px-6 py-2 rounded-lg font-bold text-sm">+ Novo Produto</button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-200">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="p-4 text-[10px] uppercase font-black text-slate-400">ID</th>
                        <th class="p-4 text-[10px] uppercase font-black text-slate-400">Nome</th>
                        <th class="p-4 text-[10px] uppercase font-black text-slate-400">Preço</th>
                        <th class="p-4 text-[10px] uppercase font-black text-slate-400">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM produtos";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr class='border-b hover:bg-slate-50 transition'>";
                        echo "<td class='p-4 font-mono text-xs'>#".$row['id']."</td>";
                        echo "<td class='p-4 font-bold'>".$row['nome']."</td>";
                        echo "<td class='p-4 text-blue-600 font-bold'>".$row['preco']."€</td>";
                        echo "<td class='p-4'>
                                <button class='text-xs font-bold text-slate-400 hover:text-black mr-2'>Editar</button>
                                <button class='text-xs font-bold text-red-400 hover:text-red-600'>Apagar</button>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>