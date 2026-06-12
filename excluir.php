<?php
@session_start();
require('./includes/connect.php');

$id = null;

// Verifica se recebeu via POST (AJAX)
if (isset($_POST['cod'])) {
    $id = intval($_POST['cod']);
}
// Se não, verifica se recebeu via GET (link direto)
elseif (isset($_GET['cod'])) {
    $id = intval($_GET['cod']);
}

if ($id) {
    $sql = "DELETE FROM tb_filmes WHERE id=$id";
    if (mysqli_query($con, $sql)) {
        // Se for AJAX, retorna JSON
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo json_encode(['status' => 'success', 'msg' => 'Filme excluído com sucesso!']);
            exit;
        } else {
            $_SESSION['msg'] = "<div class='mensagem sucesso'>Filme excluído com sucesso!</div>";
            header("Location: visualizarFilmes.php");
            exit;
        }
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo json_encode(['status' => 'error', 'msg' => 'Erro ao excluir o filme.']);
            exit;
        } else {
            $_SESSION['msg'] = "<div class='mensagem erro'>Erro ao excluir o filme: " . mysqli_error($con) . "</div>";
            header("Location: visualizarFilmes.php");
            exit;
        }
    }
} else {
    // Nenhum ID informado
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo json_encode(['status' => 'error', 'msg' => 'ID do filme não informado.']);
    } else {
        $_SESSION['msg'] = "<div class='mensagem erro'>ID do filme não informado.</div>";
        header("Location: visualizarFilmes.php");
    }
    exit;
}
?>
