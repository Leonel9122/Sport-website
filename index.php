
<?php 
// IMPORTANTE: Incluir a configuração para ter acesso à variável $conn e às sessões
include('includes/config.php'); 
include('includes/header.php'); 

?>


<main>
    <section class="relative h-[70vh] flex items-center justify-center bg-slate-900 text-white overflow-hidden">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1470" 
             alt="Ginasio" 
             class="absolute inset-0 w-full h-full object-cover opacity-60">
        
        <div class="relative z-10 text-center px-4">
            <span class="text-blue-400 font-bold tracking-[0.3em] uppercase text-sm">Nova Coleção 2024</span>
            <h1 class="text-5xl md:text-7xl font-black mt-4 mb-6 leading-tight">SUPERA OS <br> TEUS LIMITES</h1>
            <a href="#" class="inline-block bg-white text-black px-10 py-4 rounded-full font-black uppercase tracking-widest hover:bg-blue-500 hover:text-white transition-all duration-300">
                Comprar Agora
            </a>
        </div>
    </section>
    <section class="py-20 px-6 max-w-7xl mx-auto">
    <div class="flex justify-between items-end mb-12">
        <div>
            <h2 class="text-3xl font-black uppercase tracking-tighter">Destaques da Semana</h2>
            <p class="text-slate-500">Equipamento testado por atletas profissionais.</p>
        </div>
        <a href="#" class="text-sm font-bold border-b-2 border-black pb-1 hover:text-blue-600 hover:border-blue-600 transition">Ver tudo</a>
    </div>

    <?php
    // Simulando uma base de dados de produtos
    $produtos = [
        [
            'nome' => 'Leggings de Compressão',
            'preco' => '45.00€',
            'categoria' => 'Treino',
            'imagem' => 'https://images.unsplash.com/photo-1539109132314-34a936ee5586?q=80&w=500'
        ],
        [
            'nome' => 'T-shirt Performance',
            'preco' => '29.00€',
            'categoria' => 'Running',
            'imagem' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=500'
        ],
        [
            'nome' => 'Casaco Corta-vento',
            'preco' => '65.00€',
            'categoria' => 'Outdoor',
            'imagem' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=500'
        ],
        [
            'nome' => 'Calções Pro-Max',
            'preco' => '35.00€',
            'categoria' => 'Crossfit',
            'imagem' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=500'
        ]
    ];
    ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($produtos as $item): ?>
            <div class="group cursor-pointer">
                <div class="relative aspect-[3/4] overflow-hidden bg-slate-100 rounded-xl mb-4">
                    <img src="<?php echo $item['imagem']; ?>" 
                         alt="<?php echo $item['nome']; ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <button class="w-full bg-white text-black py-3 rounded-lg font-bold text-xs uppercase tracking-widest shadow-xl">
                            Adicionar ao Carrinho
                        </button>
                    </div>
                </div>

                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest"><?php echo $item['categoria']; ?></span>
                <h3 class="font-bold text-lg leading-tight mt-1"><?php echo $item['nome']; ?></h3>
                <p class="text-slate-600 font-medium mt-1"><?php echo $item['preco']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    
</section>
<section class="bg-black text-white py-20 px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12">
        
        <div class="flex flex-col items-center text-center p-6 border border-white/10 rounded-2xl">
            <div class="mb-4 text-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m13 2-2 10h8L7 22l2-10H1L13 2z"/></svg>
            </div>
            <h4 class="text-xl font-bold mb-2 uppercase italic">Alta Performance</h4>
            <p class="text-slate-400 text-sm">Tecidos de compressão que auxiliam na recuperação muscular e melhoram o rendimento.</p>
        </div>

        <div class="flex flex-col items-center text-center p-6 border border-white/10 rounded-2xl">
            <div class="mb-4 text-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h4 class="text-xl font-bold mb-2 uppercase italic">Durabilidade</h4>
            <p class="text-slate-400 text-sm">Costuras reforçadas e materiais premium feitos para resistir aos treinos mais intensos.</p>
        </div>

        <div class="flex flex-col items-center text-center p-6 border border-white/10 rounded-2xl">
            <div class="mb-4 text-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
            </div>
            <h4 class="text-xl font-bold mb-2 uppercase italic">Sustentabilidade</h4>
            <p class="text-slate-400 text-sm">Compromisso com o meio ambiente utilizando poliéster reciclado em 60% da coleção.</p>
        </div>

    </div>
</section>
<div class="max-w-3xl mx-auto my-20 p-8 bg-slate-50 rounded-3xl">
    <h3 class="font-bold text-2xl mb-6 italic uppercase tracking-tighter">Avaliações de Compradores</h3>
    
    <?php if(isset($_SESSION['user_id'])): ?>
        <?php
        $u_id = $_SESSION['user_id'];
        $p_id = 1; // ID do produto que estamos a ver

        // VERIFICAÇÃO: O utilizador já comprou este produto?
        $sql_verificar = "SELECT id FROM compras WHERE utilizador_id = $u_id AND produto_id = $p_id";
        $res_verificar = mysqli_query($conn, $sql_verificar);
        
        if (mysqli_num_rows($res_verificar) > 0): ?>
            <div class="bg-white p-6 rounded-2xl border border-green-100 shadow-sm">
                <p class="text-xs font-bold mb-3 uppercase text-green-600">✓ Compra Verificada: Deixa a tua opinião</p>
                <form action="processar_comentario.php" method="POST" class="space-y-3">
                    <input type="hidden" name="produto_id" value="1">
                    <textarea name="comentario" placeholder="Como foi a tua experiência com este produto?" 
                              class="w-full p-4 rounded-xl bg-slate-50 border-none ring-1 ring-slate-200 focus:ring-2 focus:ring-black text-sm outline-none transition" required></textarea>
                    <button type="submit" class="bg-black text-white px-8 py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-blue-600 transition-all">
                        Publicar Avaliação
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="text-center p-6 bg-amber-50 rounded-2xl border border-amber-100">
                <p class="text-sm text-amber-800 font-medium italic">
                    Apenas clientes que adquiriram este artigo podem deixar uma avaliação.
                </p>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center p-6 bg-blue-50 rounded-2xl border border-blue-100">
            <p class="text-sm text-blue-800 font-medium">Faz <a href="login.php" class="font-black underline">login</a> para ver se podes avaliar este produto.</p>
        </div>
    <?php endif; ?>
</div>
<?php 
include('includes/footer.php'); ?>
</main>

<?php // include('includes/footer.php'); ?>
</body>
</html>