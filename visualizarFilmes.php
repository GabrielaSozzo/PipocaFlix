<?php include('./includes/header.php'); ?>
<?php
@session_start();
require('./includes/connect.php');

$filmes = mysqli_query($con, "SELECT * FROM tb_filmes");
?>
<div class="container-filmes">

  <!-- GRID DE CARDS -->
  <div class="grid-filmes" id="listaFilmes">
    <?php while ($filme = mysqli_fetch_assoc($filmes)): ?>
      <div class="filme-card" data-id="<?php echo $filme['id']; ?>">
        <img src="<?php echo $filme['foto']; ?>" alt="<?php echo htmlspecialchars($filme['titulo'], ENT_QUOTES); ?>">
        <div class="card-body">
          <h3><?php echo htmlspecialchars($filme['titulo'], ENT_QUOTES); ?></h3>
          <p class="meta"><?php echo htmlspecialchars($filme['genero'], ENT_QUOTES); ?> · <?php echo htmlspecialchars($filme['duracao'], ENT_QUOTES); ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- ÁREA DE DETALHES -->
  <?php
  $filmesDetalhes = mysqli_query($con, "SELECT * FROM tb_filmes");
  while ($f = mysqli_fetch_assoc($filmesDetalhes)): ?>
    <div class="detalhe-filme" id="detalhe-<?php echo $f['id']; ?>">
      <div class="detalhe-conteudo">
        <div class="detalhe-imagem">
          <img src="<?php echo $f['foto']; ?>" alt="<?php echo htmlspecialchars($f['titulo'], ENT_QUOTES); ?>">
        </div>

        <div class="detalhe-info">
          <h2><?php echo htmlspecialchars($f['titulo'], ENT_QUOTES); ?></h2>

          <div class="info-linhas">
            <p><strong>Data de estreia:</strong> <?php echo htmlspecialchars($f['data_estreia'], ENT_QUOTES); ?></p>
            <p><strong>Distribuidora:</strong> <?php echo htmlspecialchars($f['distribuidora'], ENT_QUOTES); ?></p>
            <p><strong>Diretor:</strong> <?php echo htmlspecialchars($f['diretor'], ENT_QUOTES); ?></p>
            <p><strong>Gênero:</strong> <?php echo htmlspecialchars($f['genero'], ENT_QUOTES); ?></p>
            <p><strong>Duração:</strong> <?php echo htmlspecialchars($f['duracao'], ENT_QUOTES); ?></p>
            <p><strong>Classificação:</strong> <?php echo htmlspecialchars($f['classificacao'], ENT_QUOTES); ?></p>
            <p><strong>Ator principal:</strong> <?php echo htmlspecialchars($f['ator_principal'], ENT_QUOTES); ?></p>
          </div>

          <div class="sinopse">
            <h4>Sinopse</h4>
            <p><?php echo nl2br(htmlspecialchars($f['sinopse'], ENT_QUOTES)); ?></p>
          </div>

         <div class="botoes-detalhes">
            <!-- Alterar -->
            <a class="btn vermelho" href="alterar.php?cod=<?php echo $f['id']; ?>">Alterar</a>
            <!-- Excluir via AJAX -->
            <button class="btn cinza" onclick="excluirFilme(<?php echo $f['id']; ?>)">Excluir</button>
            <button class="btn voltar" type="button" onclick="voltarLista()">⬅ Voltar</button>
         </div>
        </div>
      </div>
    </div>
  <?php endwhile; ?>

</div>

<?php include('./includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="includes/app.js"></script>

<script>
function excluirFilme(id){
    if(confirm('Deseja realmente excluir este filme?')){
        $.ajax({
            url: 'excluir.php',
            type: 'POST',
            data: {cod: id},
            success: function(response){
                alert('Filme excluído com sucesso!');
                location.reload();
            },
            error: function(){
                alert('Erro ao excluir o filme.');
            }
        });
    }
}
</script>
