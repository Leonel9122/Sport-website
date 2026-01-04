<?php include('includes/header.php'); ?>

<main class="min-h-[80vh] flex items-center justify-center bg-slate-50 px-6 py-12">
    <div class="bg-white p-10 rounded-3xl shadow-sm border border-slate-100 w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black italic tracking-tighter">REGISTO</h2>
            <p class="text-slate-500 text-sm">Cria a tua conta SportMax</p>
        </div>

        <form action="processar_registo.php" method="POST" class="space-y-4">
            <div>
                <label class="text-[10px] uppercase font-bold mb-1 block">Nome Completo</label>
                <input type="text" name="nome" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none">
            </div>
            <div>
                <label class="text-[10px] uppercase font-bold mb-1 block">Email</label>
                <input type="email" name="email" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none">
            </div>
            <div>
                <label class="text-[10px] uppercase font-bold mb-1 block">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none">
            </div>
            
            <button type="submit" class="w-full bg-black text-white py-4 rounded-xl font-bold uppercase tracking-widest hover:bg-blue-600 transition-all duration-300">
                Criar Conta
            </button>
        </form>
    </div>
</main>

<?php include('includes/footer.php'); ?>