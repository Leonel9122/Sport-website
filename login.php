<?php include('includes/header.php'); ?>

<main class="min-h-[80vh] flex items-center justify-center bg-slate-50 px-6 py-12">
    <div class="bg-white p-10 rounded-3xl shadow-sm border border-slate-100 w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black italic tracking-tighter">LOGIN</h2>
            <p class="text-slate-500 text-sm">Bem-vindo de volta à SportMax</p>
        </div>

        <?php if(isset($_GET['erro'])): ?>
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-xs font-bold text-center">
                Email ou password incorretos!
            </div>
        <?php endif; ?>

        <form action="processar_login.php" method="POST" class="space-y-4">
            <div>
                <label class="text-[10px] uppercase font-bold mb-1 block">Email</label>
                <input type="email" name="email" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none">
            </div>
            <div>
                <label class="text-[10px] uppercase font-bold mb-1 block">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none">
            </div>
            
            <button type="submit" class="w-full bg-black text-white py-4 rounded-xl font-bold uppercase tracking-widest hover:bg-blue-600 transition-all duration-300">
                Entrar
            </button>
        </form>

        <p class="text-center mt-6 text-sm text-slate-500">
            Ainda não tens conta? <a href="registo.php" class="text-black font-bold border-b border-black">Regista-te aqui</a>
        </p>
    </div>
</main>

<?php include('includes/footer.php'); ?>