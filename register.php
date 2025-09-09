<?php
session_start();
require 'includes/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$mensagem = '';
$mensagem_tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $mensagem = 'Erro de validação CSRF.';
        $mensagem_tipo = 'danger';
    } else {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = $_POST['senha'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mensagem = 'Formato de e-mail inválido.';
            $mensagem_tipo = 'danger';
        } else {
            $senha_hashed = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
            $stmt = $conexao->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("sss", $nome, $email, $senha_hashed);

                if ($stmt->execute()) {
                    $mensagem = 'Cadastro realizado com sucesso! Você já pode fazer login.';
                    $mensagem_tipo = 'success';
                } else {
                    if ($conexao->errno === 1062) {
                        $mensagem = 'Este e-mail já está em uso.';
                    } else {
                        $mensagem = 'Erro ao cadastrar usuário: ' . $stmt->error;
                    }
                    $mensagem_tipo = 'danger';
                }
                $stmt->close();
            } else {
                $mensagem = 'Erro interno: não foi possível preparar a consulta.';
                $mensagem_tipo = 'danger';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <div class="register-container">
            <h2>Cadastro de Usuário</h2>
            <?php if (!empty($mensagem)) : ?>
                <div class="alert alert-<?php echo htmlspecialchars($mensagem_tipo); ?>" role="alert">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>
            <form action="register.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome Completo</label>
                    <input type="text" class="form-control" id="nome" name="nome" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required autocomplete="email">
                </div>
                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" required autocomplete="new-password">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                    <a href="login.php" class="btn btn-link text-center mt-2">Já tem uma conta? Faça login</a>
                </div>
            </form>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>