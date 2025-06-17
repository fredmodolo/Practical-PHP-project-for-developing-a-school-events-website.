<?php
session_start(); 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit(); 
}
$nome_pra_saudar = $_SESSION['user_email'] ?? 'Usuário';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Painel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h2 class="text-center mb-4">Olá, <?php echo htmlspecialchars($nome_pra_saudar); ?>!</h2>
        <p class="text-center lead">Bem-vindo ao seu painel!</p>

        <a href="criar_evento.php" class="card-link">Criar Evento</a>
        <a href="index.php" class="card-link">Eventos Públicos</a>
        <a href="logout.php" class="card-link danger">Sair da Conta</a>
        </div>
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>