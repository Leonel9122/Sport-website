<?php include('includes/header.php'); ?>

<main class="bg-slate-50 py-20 px-6">
    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-sm overflow-hidden flex flex-col md:flex-row">
        
        <div class="bg-black text-white p-12 md:w-1/3">
            <h2 class="text-3xl font-black italic mb-6">FALA <br>CONNOSCO</h2>
            <p class="text-slate-400 text-sm mb-8">Dúvidas sobre o teu pedido ou sobre a nova coleção?</p>
            
            <div class="space-y-6">
                <div>
                    <p class="text-[10px] uppercase tracking-widest text-blue-500 font-bold">Email</p>
                    <p class="text-sm">suporte@sportmax.pt</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-widest text-blue-500 font-bold">Localização</p>
                    <p class="text-sm">Lisboa, Portugal</p>
                </div>
            </div>
        </div>

        <div class="p-12 md:w-2/3">
            <?php
            // Lógica simples para mostrar mensagem de sucesso
            if (isset($_GET['status']) && $_GET['status'] == 'sucesso') {
                echo '<div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 text-sm font-bold tracking-tight">
                        Mensagem enviada com sucesso! Entraremos em contacto brevemente.
                      </div>';
            }
            ?>

            <form action="processar_contacto.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] uppercase font-bold mb-1 block">Nome</label>
                        <input type="text" name="nome" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none transition">
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold mb-1 block">Email</label>
                        <input type="email" name="email" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] uppercase font-bold mb-1 block">Assunto</label>
                    <select name="assunto" class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none transition">
                        <option>Dúvida sobre Encomenda</option>
                        <option>Trocas e Devoluções</option>
                        <option>Parcerias</option>
                        <option>Outro</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] uppercase font-bold mb-1 block">Mensagem</label>
                    <textarea name="mensagem" rows="4" required class="w-full bg-slate-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-black outline-none transition"></textarea>
                </div>
                <button type="submit" class="w-full bg-black text-white py-4 rounded-lg font-bold uppercase tracking-widest hover:bg-blue-600 transition-colors duration-300">
                    Enviar Mensagem
                </button>
            </form>
        </div>
    </div>
</main>

<?php include('includes/footer.php'); ?>