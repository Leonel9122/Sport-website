<?php 
include('includes/config.php'); 
include('includes/header.php'); 
?>

<main class="bg-slate-50 min-h-screen py-20 px-6">
    <div class="max-w-5xl mx-auto text-center mb-16">
        <span class="text-blue-600 font-black uppercase tracking-[0.3em] text-xs">Junta-te à Equipa</span>
        <h2 class="text-4xl md:text-5xl font-black italic mt-4 tracking-tighter uppercase">Ofertas de Emprego</h2>
        <p class="text-slate-500 mt-4">Vem ajudar-nos a moldar o futuro da alta performance desportiva.</p>
    </div>

    <div class="max-w-4xl mx-auto space-y-6">
        <?php
        $sql_jobs = "SELECT * FROM empregos ORDER BY data_publicacao DESC";
        $res_jobs = mysqli_query($conn, $sql_jobs);

        if (mysqli_num_rows($res_jobs) > 0) {
            while($job = mysqli_fetch_assoc($res_jobs)) {
                ?>
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex flex-col md:flex-row justify-between items-center group hover:shadow-lg transition-all duration-300">
                    <div>
                        <div class="flex gap-3 mb-2">
                            <span class="bg-blue-50 text-blue-600 text-[10px] font-black px-3 py-1 rounded-full uppercase"><?php echo $job['departamento']; ?></span>
                            <span class="text-slate-400 text-[10px] font-bold uppercase py-1"><?php echo $job['localizacao']; ?></span>
                        </div>
                        <h3 class="text-xl font-black italic uppercase tracking-tight group-hover:text-blue-600 transition"><?php echo $job['titulo']; ?></h3>
                        <p class="text-slate-500 text-sm mt-2 max-w-lg"><?php echo $job['descricao']; ?></p>
                    </div>
                    <div class="mt-6 md:mt-0">
                        <a href="mailto:carreiras@sportmax.pt?subject=Candidatura: <?php echo $job['titulo']; ?>" 
                           class="inline-block bg-black text-white px-8 py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-blue-600 transition">
                            Candidatar-me
                        </a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='text-center p-12 bg-white rounded-3xl border border-dashed border-slate-300'>
                    <p class='text-slate-400 italic'>De momento não temos vagas abertas. Volta mais tarde!</p>
                  </div>";
        }
        ?>
    </div>
</main>

<?php include('includes/footer.php'); ?>