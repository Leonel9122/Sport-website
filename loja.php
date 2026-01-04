<?php 
include('includes/config.php'); 
include('includes/header.php'); 

// 1. Capturar filtros da URL
$pesquisa = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// 2. Query Dinâmica
$sql = "SELECT * FROM produtos WHERE nome LIKE '%$pesquisa%'";
$res = mysqli_query($conn, $sql);
?>

<main class="bg-white min-h-screen">
    <section class="py-12 px-6 bg-slate-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-3xl font-black italic uppercase tracking-tighter">Todos os Produtos</h1>
                <p class="text-slate-500 text-sm">Equipamento de elite para a tua melhor performance.</p>
            </div>
            
            <form action="loja.php" method="GET" class="flex gap-2 w-full md:w-auto">
                <div class="relative flex-1">
                    <input type="text" name="search" value="<?php echo $pesquisa; ?>" 
                           placeholder="O que procuras?" 
                           class="w-full md:w-80 pl-4 pr-4 py-3 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-black">
                </div>
                <button type="submit" class="bg-black text-white px-8 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-blue-600 transition-all">
                    Pesquisar
                </button>
            </form>
        </div>
    </section>

    <section class="py-16 px-6 max-w-7xl mx-auto">
        <?php if ($pesquisa != ''): ?>
            <p class="mb-8 text-sm">A mostrar resultados para: <strong>"<?php echo $pesquisa; ?>"</strong></p>
        <?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <?php
            if (mysqli_num_rows($res) > 0) {
                while($item = mysqli_fetch_assoc($res)) {
                    ?>
                    <div class="group">
                        <div class="relative aspect-[4/5] overflow-hidden bg-slate-100 rounded-2xl mb-4">
                            <img src="<?php echo $item['imagem']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <button class="w-full bg-white text-black py-3 rounded-lg font-bold text-[10px] uppercase tracking-widest">
                                    Adicionar ao Carrinho
                                </button>
                            </div>
                        </div>
                        <h3 class="font-bold uppercase italic tracking-tight"><?php echo $item['nome']; ?></h3>
                        <p class="text-lg font-black text-blue-600"><?php echo number_format($item['preco'], 2); ?>€</p>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='col-span-full text-center py-20 bg-white border border-dashed rounded-3xl'>
                        <p class='text-slate-400 font-medium italic'>Não encontramos o que procuras. Tenta outro termo!</p>
                      </div>";
            }
            ?>
        </div>
    </section>
</main>

<?php include('includes/footer.php'); ?>