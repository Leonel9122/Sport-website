<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportMax | Performance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body className="bg-white text-slate-900">
    <div class="bg-slate-100 py-2 text-center text-[10px] uppercase tracking-[0.2em] font-bold">
        Portes grátis em encomendas superiores a 50€
    </div>

    <nav class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
        <div class="text-2xl font-black italic tracking-tighter">SPORTMAX</div>
        
        <div class="hidden md:flex gap-8 text-sm font-bold uppercase tracking-widest">
            <?php $pagina_atual = basename($_SERVER['PHP_SELF']); ?>

            <a href="index.php" class="<?php echo ($pagina_atual == 'index.php') ? 'text-blue-600' : 'text-black'; ?>">Início</a>
            <a href="loja.php" class="<?php echo ($pagina_atual == 'loja.php') ? 'text-blue-600' : 'text-black'; ?>">Loja</a>  
            <a href="carreiras.php" class="<?= ($pagina_atual == 'carreiras.php') ? 'text-blue-600' : 'hover:text-blue-600' ?>">Carreiras</a>
            <a href="contacto.php" class="<?php echo ($pagina_atual == 'contacto.php') ? 'text-blue-600' : 'text-black'; ?>">Contacto</a>
            
            <?php if(isset($_SESSION['user_tipo']) && $_SESSION['user_tipo'] == 'admin'): ?>
                <a href="admin_dashboard.php" class="text-blue-600 font-black">PAINEL ADMIN</a>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-4">
            <?php if(isset($_SESSION['user_nome'])): ?>
                <span class="text-xs font-bold">Olá, <?php echo $_SESSION['user_nome']; ?></span>
                <a href="logout.php" class="text-[10px] bg-red-500 text-white px-3 py-1 rounded-full uppercase">Sair</a>
            <?php else: ?>
                <a href="login.php" class="font-bold text-sm">LOGIN</a>
                <a href="registo.php" class="bg-black text-white px-4 py-2 rounded-lg text-xs font-bold uppercase">Registar</a>
            <?php endif; ?>
        </div>
    </nav>