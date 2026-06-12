<?php
session_start();
require('./includes/connect.php');

// Verifica se veio algo via POST
//if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mostra os dados enviados (para testar)
    echo "<pre>";
    var_dump($_POST);
    var_dump($_FILES);
    echo "</pre>";
    
    // exit;

    // Recebe os dados
    $titulo = $_POST['titulo'];
    $data_estreia = $_POST['data_estreia'];
    $distribuidora = $_POST['distribuidora'];
    $diretor = $_POST['diretor'];
    $genero = $_POST['genero'];
    $duracao = $_POST['duracao'];
    $classificacao = $_POST['classificacao'];
    $ator_principal = $_POST['ator_principal'];
    $sinopse = $_POST['sinopse'];

    // Upload da imagem
    $foto = $_FILES['foto'];
    $nome_arquivo = md5(time()) . ".jpg";
    $caminho = "assets/images/" . $nome_arquivo;

    if (move_uploaded_file($foto['tmp_name'], $caminho)) {

        // Insere no banco
        $sql = "INSERT INTO tb_filmes 
                (titulo, data_estreia, distribuidora, diretor, foto, genero, duracao, classificacao, ator_principal, sinopse)
                VALUES
                ('$titulo', '$data_estreia', '$distribuidora', '$diretor', '$caminho', '$genero', '$duracao', '$classificacao', '$ator_principal', '$sinopse')";

        if (mysqli_query($con, $sql)) {
            $_SESSION['msg'] = "<div class='mensagem sucesso'>🎬 Filme cadastrado com sucesso!</div>";
        } else {
            $_SESSION['msg'] = "<div class='mensagem erro'>❌ Erro ao cadastrar filme: " . mysqli_error($con) . "</div>";
        }

        header("Location: addFilme.php");
        exit;
            header("Location: addFilme.php");
            exit;
    } else {
        $_SESSION['msg'] = "<div class='mensagem erro'>❌ Erro ao cadastrar filme: " . mysqli_error($con) . "</div>";
        header("Location: addFilme.php");
        exit;
}
?>