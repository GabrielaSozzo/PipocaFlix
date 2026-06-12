<?php
include('./includes/header.php');
require('./includes/connect.php');
@session_start();

if (!isset($_GET['cod'])) {
  echo "<p>Filme não encontrado.</p>";
  exit;
}

$id = $_GET['cod'];
$sql = "SELECT * FROM tb_filmes WHERE id = $id";
$result = mysqli_query($con, $sql);
$filme = mysqli_fetch_assoc($result);

if (!$filme) {
  echo "<p>Filme não encontrado.</p>";
  exit;
}
?>

<main class="site-main">
  <form action="alterar.act.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $filme['id']; ?>">
    <input type="hidden" name="foto_atual" value="<?php echo $filme['foto']; ?>">

    <div class="main-container">
      <!-- Coluna 1 -->
      <div class="coluna">
        <div class="linha">
          <label for="titulo">TÍTULO:</label>
          <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($filme['titulo']); ?>">
        </div>

        <div class="linha">
          <label for="data_estreia">DATA ESTREIA:</label>
          <input type="date" id="data_estreia" name="data_estreia" value="<?php echo $filme['data_estreia']; ?>">
        </div>

        <div class="linha">
                        <label for="distribuidora">DISTRIBUIDORA:</label>
                        <select name="distribuidora" id="distribuidora" >
                            <option value="Sony Pictures">Sony Pictures</option>
                            <option value="Universal Pictures">Universal Pictures</option>
                            <option value="Warner Bros">Warner Bros.</option>
                            <option value="Walt Disney Studios">Walt Disney Studios</option>
                            <option value="Paramount Pictures">Paramount Pictures</option>
                            <option value="20th Century Studios">20th Century Studios (antiga 20th Century Fox)</option>
                            <option value="DreamWorks Pictures">DreamWorks Pictures</option>
                            <option value="Lionsgate">Lionsgate</option>
                            <option value="Netflix">Netflix</option>
                            <option value="Amazon Studios">Amazon Studios</option>
                            <option value="HBO Films">HBO Films</option>
                            <option value="A24">A24</option>
                            <option value="Columbia Pictures">Columbia Pictures</option>
                            <option value="MGM Studios">MGM Studios</option>
                            <option value="Focus Features">Focus Features</option>
                            <option value="Paris Filmes">Paris Filmes</option>
                            <option value="Globo Filmes">Globo Filmes</option>
                            <option value="Outra">Outra</option>
                        </select>
                    </div>

        <div class="linha">
          <label for="diretor">DIRETOR:</label>
          <input type="text" id="diretor" name="diretor" value="<?php echo htmlspecialchars($filme['diretor']); ?>">
        </div>
      </div>

      <!-- Coluna 2 -->
      <div class="coluna coluna-central">
        <label for="foto" class="upload-area">
          <input type="file" id="foto" name="foto" hidden>
          <i class="fa-solid fa-download icone"></i>
          <p>ALTERAR POSTER</p>
          <img src="<?php echo $filme['foto']; ?>" width="100%" style="border-radius:10px;margin-top:10px;">
        </label>
      </div>

      <!-- Coluna 3 -->
      <div class="coluna">
        <div class="linha">
                        <label for="genero">GÊNERO:</label>
                        <select name="genero" id="genero">
                            <option value="Terror">Terror</option>
                            <option value="Suspense">Suspense</option>
                            <option value="Comédia">Comédia</option>
                            <option value="Ação">Ação</option>
                            <option value="Drama">Drama</option>
                            <option value="Ficção Científica">Ficção Científica</option>
                            <option value="Romance">Romance</option>
                            <option value="Documentário">Documentário</option>
                            <option value="Animação">Animação</option>
                            <option value="Fantasia">Fantasia</option>
                            <option value="Musical">Musical</option>
                            <option value="Aventura">Aventura</option>
                            <option value="Guerra">Guerra</option>
                            <option value="Biografia">Biografia</option>
                        </select>
                    </div>

        <div class="linha">
          <label for="duracao">DURAÇÃO:</label>
          <input type="text" id="duracao" name="duracao" value="<?php echo htmlspecialchars($filme['duracao']); ?>">
        </div>

        <div class="linha">
                        <label for="classificacao">CLASSIFICAÇÃO:</label>
                        <select name="classificacao" id="classificacao" >
                            <option value="Livre">Livre</option>
                            <option value="Não recomendado para menores de 10 anos">Não recomendado para menores de 10 anos</option>
                            <option value="Não recomendado para menores de 12 anos">Não recomendado para menores de 12 anos</option>
                            <option value="Não recomendado para menores de 14 anos">Não recomendado para menores de 14 anos</option>
                            <option value="Não recomendado para menores de 16 anos">Não recomendado para menores de 16 anos</option>
                            <option value="Não recomendado para menores de 18 anos">Não recomendado para menores de 18 anos</option>
                        </select>
                    </div>

        <div class="linha">
          <label for="ator_principal">ATOR PRINCIPAL:</label>
          <input type="text" id="ator_principal" name="ator_principal" value="<?php echo htmlspecialchars($filme['ator_principal']); ?>">
        </div>
      </div>
    </div>

    <div class="sinopse-area">
      <label for="sinopse">SINOPSE:</label>
      <textarea id="sinopse" name="sinopse"><?php echo htmlspecialchars($filme['sinopse']); ?></textarea>
    </div>

    <div class="botao-enviar">
      <button type="submit">SALVAR ALTERAÇÕES</button>
    </div>
  </form>
</main>
<script src="includes/app.js"></script>
<?php include('./includes/footer.php'); ?>
