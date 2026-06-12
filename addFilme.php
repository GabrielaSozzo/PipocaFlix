
<?php include('./includes/header.php'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PipocaFlix</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  </head>
  <body>



    <!-- Inicio da main -->
    <main class="site-main">
       

        <!-- Inicio do formulario -->
        <form action="addFilme.act.php" method="post" enctype="multipart/form-data">
            <!-- Inicio da div main-container -->
            <div class="main-container">
                <!-- Coluna 1 -->
                <div class="coluna">
                    <!-- Linha 1 -->
                    <div class="linha">
                        <label for="titulo">TÍTULO:</label>
                        <input type="text" id="titulo" placeholder="Digite o título do filme"  name="titulo"/>
                    </div>
                    <!-- Linha 2 -->
                    <div class="linha">
                        <label for="data">DATA ESTREIA:</label>
                        <input type="date" id="data"  name="data_estreia"/>
                    </div>
                    <!-- Linha 3 -->
                    <div class="linha">
                        <label for="distribuidora">DISTRIBUIDORA:</label>
                        <select name="distribuidora" id="distribuidora" >
                            <option value="" disabled selected hidden>Selecione a distribuidora do filme</option>
                            <option value="Sony Pictures">Sony Pictures</option>
                            <option value="Universal Pictures">Universal Pictures</option>
                            <option value="Warner Bros">Warner Bros</option>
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
                            <option value="Outra">Outra</option>
                        </select>
                    </div>
                    <!-- Linha 4 -->
                    <div class="linha">
                        <label for="diretor">DIRETOR:</label>
                        <input type="text" id="diretor" placeholder="Digite o nome do diretor"  name="diretor"/>
                    </div>
                </div>
                <!-- Final da 1 coluna -->

                <!-- Coluna 2 -->
                <div class="coluna coluna-central">
                    <label for="arquivo" class="upload-area">
                        <input type="file" id="arquivo" hidden name="foto"/>
                        <i class="fa-solid fa-download icone"></i>
                        <p>SELECIONE</p>
                        <p>O ARQUIVO</p>
                    </label>
                </div>
                <!-- Final da 2 coluna -->

                <!-- Coluna 3 -->
                <div class="coluna">
                    <!-- Linha 1 -->
                    <div class="linha">
                        <label for="genero">GÊNERO:</label>
                        <select name="genero" id="genero">
                            <option value="" disabled selected hidden>Selecione o gênero do filme</option>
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
                    <!-- Linha 2 -->
                    <div class="linha">
                        <label for="duracao">DURAÇÃO:</label>
                        <input type="text" id="duracao" placeholder="Ex: 2h 10min" name="duracao"/>
                    </div>
                    <!-- Linha 3 -->
                    <div class="linha">
                        <label for="classificacao">CLASSIFICAÇÃO:</label>
                        <select name="classificacao" id="classificacao" >
                            <option value="" disabled selected hidden>Selecione a classificação do filme</option>
                            <option value="Livre">Livre</option>
                            <option value="Não recomendado para menores de 10 anos">Não recomendado para menores de 10 anos</option>
                            <option value="Não recomendado para menores de 12 anos">Não recomendado para menores de 12 anos</option>
                            <option value="Não recomendado para menores de 14 anos">Não recomendado para menores de 14 anos</option>
                            <option value="Não recomendado para menores de 16 anos">Não recomendado para menores de 16 anos</option>
                            <option value="Não recomendado para menores de 18 anos">Não recomendado para menores de 18 anos</option>
                        </select>
                    </div>
                
                    <!-- Linha 4 -->
                    <div class="linha">
                        <label for="ator">ATOR PRINCIPAL:</label>
                        <input type="text" id="ator" placeholder="Digite o ator principal do filme" name="ator_principal"/>
                    </div>

                </div>
                <!-- Final da 3 coluna -->

            </div>
            <!-- Final da div main-container -->

            <!-- Sinopse -->
            <div class="sinopse-area">
                <label for="sinopse">SINOPSE:</label>
                <textarea id="sinopse" placeholder="Digite a sinopse do filme" name="sinopse"></textarea>
            </div>

            <!-- Botão -->
            <div class="botao-enviar">
                <button>ENVIAR</button>
            </div>

        </form>
        <!-- Final do formulario -->
    </main>
    <!-- Final da main -->

    
    <script>
document.addEventListener("DOMContentLoaded", () => {
  const msg = document.querySelector('.mensagem');
  if (msg) {
    // Anima entrada
    setTimeout(() => {
      msg.style.top = "30px";
      msg.style.opacity = "1";
    }, 200);

    // Some suavemente após 4s
    setTimeout(() => {
      msg.style.opacity = "0";
      msg.style.top = "-100px";
    }, 4000);
  }
});
</script>

  </body>
</html>
