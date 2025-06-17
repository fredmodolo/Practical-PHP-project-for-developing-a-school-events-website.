<?php
session_start(); 

if (!isset($_SESSION['user_id'])) {

    header('Location: login.php');
    exit();
}

require 'includes/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php?erro=id_nao_fornecido'); 
    exit();
}

$id_evento_a_deletar = htmlspecialchars($_GET['id']);
$nome_imagem_antiga = null; 

$sql_verifica = "SELECT imagem, usuario_id FROM eventos WHERE id = ?";
$stmt_verifica = $conexao->prepare($sql_verifica);

if ($stmt_verifica) {
    $stmt_verifica->bind_param("i", $id_evento_a_deletar);
    $stmt_verifica->execute();
    $resultado_verifica = $stmt_verifica->get_result();

    if ($resultado_verifica->num_rows === 1) {
        $dados_evento = $resultado_verifica->fetch_assoc();

        if ($dados_evento['usuario_id'] != $_SESSION['user_id']) {

            header('Location: dashboard.php?erro=permissao_negada'); 
            exit();
        }

        $nome_imagem_antiga = $dados_evento['imagem'];

    } else {
        header('Location: dashboard.php?erro=evento_nao_encontrado');
        exit();
    }
    $stmt_verifica->close();
} else {
    header('Location: dashboard.php?erro=erro_interno');
    exit();
}

$sql_delete = "DELETE FROM eventos WHERE id = ? AND usuario_id = ?";
$stmt_delete = $conexao->prepare($sql_delete);

if ($stmt_delete) {
    $stmt_delete->bind_param("ii", $id_evento_a_deletar, $_SESSION['user_id']);

    if ($stmt_delete->execute()) {
    
        if ($nome_imagem_antiga && file_exists('assets/img/' . $nome_imagem_antiga)) {
            unlink('assets/img/' . $nome_imagem_antiga); 
        }
        
        header('Location: dashboard.php?sucesso=evento_excluido'); 
        exit();
    } else {
        
        header('Location: dashboard.php?erro=falha_exclusao_db');
        exit();
    }
    $stmt_delete->close();
} else {
    
    header('Location: dashboard.php?erro=erro_interno_delete');
    exit();
}
?>