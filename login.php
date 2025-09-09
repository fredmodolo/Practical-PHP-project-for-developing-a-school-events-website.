<?php
session_start();
require 'includes/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_message = "Erro de validação CSRF.";
    } else {
        $email = trim($_POST['email']);
        $senha = trim($_POST['senha']);

        if (empty($email) || empty($senha)) {
            $error_message = "Por favor, preencha todos os campos.";
        } else {
            $stmt = $conexao->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = ?");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $resultado = $stmt->get_result();

                if ($resultado->num_rows === 1) {
                    $usuario = $resultado->fetch_assoc();
                    if (password_verify($senha, $usuario['senha'])) {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $usuario['id'];
                        $_SESSION['user_email'] = $usuario['email'];
                        $_SESSION['user_name'] = $usuario['nome'];
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        $error_message = "E-mail ou senha inválidos.";
                    }
                } else {
                    $error_message = "E-mail ou senha inválidos.";
                }
                $stmt->close();
            } else {
                $error_message = "Erro interno: não foi possível preparar a consulta.";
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
    <title>Login - Sistema de Gestão de Eventos Estudantis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="login-container">
            <h2>Login</h2>
            <?php if (!empty($error_message)) : ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            <form action="login.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required autocomplete="email">
                </div>
                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" required autocomplete="current-password">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Entrar</button>
                    <a href="register.php" class="btn btn-link text-center mt-2">Não tem uma conta? Cadastre-se</a>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>