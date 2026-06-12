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
    <?php
session_start();
if (isset($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}
?>


    <!-- Inicio do header -->
    <header class="site-header">

        <!-- Botão a esquerda -->
        <button class="btn-left">
            <a href="addFilme.php">Cadastrar Filmes</a>
        </button>

        <!-- div com o logo -->
        <div class="logo-container">
            <img src="assets/images/logo-pipoca.png" alt="Logo do site" class="logo" />
            <h1 class="site-title">PipocaFlix ✨</h1>
        </div>

        <!-- Botão a direita -->
        <button class="btn-right">
            <a href="visualizarFilmes.php">Visualizar Filmes</a>
        </button>
    </header>
    <!-- Final do header -->