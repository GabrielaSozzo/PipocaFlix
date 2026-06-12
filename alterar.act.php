<?php
@session_start();
require('./includes/connect.php');

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$data_estreia = $_POST['data_estreia'];
$distribuidora = $_POST['distribuidora'];
$diretor = $_POST['diretor'];
$genero = $_POST['genero'];
$duracao = $_POST['duracao'];
$classificacao = $_POST['classificacao'];
$ator_principal = $_POST['ator_principal'];
$sinopse = $_POST['sinopse'];
$foto_atual = $_POST['foto_atual'];

// Upload da nova imagem, se existir
if ($_FILES['foto']['size'] > 0) {
    $foto = $_FILES['foto'];
    $novo_nome = "assets/images/" . md5(time()) . ".jpg";
    move_uploaded_file($foto['tmp_name'], $novo_nome);
    $foto_atual = $novo_nome;
}

// Atualiza no banco
$sql = "UPDATE tb_filmes SET 
          titulo='$titulo', 
          data_estreia='$data_estreia',
          distribuidora='$distribuidora',
          diretor='$diretor',
          genero='$genero',
          duracao='$duracao',
          classificacao='$classificacao',
          ator_principal='$ator_principal',
          sinopse='$sinopse',
          foto='$foto_atual'
        WHERE id=$id";

if (mysqli_query($con, $sql)) {
    $_SESSION['msg'] = "<div class='mensagem sucesso'>✅ Alterações salvas com sucesso!</div>";
} else {
    $_SESSION['msg'] = "<div class='mensagem erro'>❌ Erro ao salvar: " . mysqli_error($con) . "</div>";
}

header("Location: visualizarFilmes.php");

exit;
?>
