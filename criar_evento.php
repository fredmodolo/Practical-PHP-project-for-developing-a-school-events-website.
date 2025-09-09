<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require 'includes/config.php';

$mensagem = '';
$mensagem_tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $mensagem = 'Erro de validação CSRF.';
        $mensagem_tipo = 'danger';
    } else {
        $titulo = trim($_POST['titulo']);
        $descricao = trim($_POST['descricao']);
        $local = trim($_POST['local']);
        $data = $_POST['data'];
        $horario = $_POST['horario'];
        $categoria = trim($_POST['categoria']);
        $usuario_id = $_SESSION['user_id'];
        $nome_arquivo_imagem = null;

        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $arquivo_temp = $_FILES['imagem']['tmp_name'];
            $nome_original = $_FILES['imagem']['name'];
            $tamanho_arquivo = $_FILES['imagem']['size'];

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $tipo_arquivo = finfo_file($finfo, $arquivo_temp);
            finfo_close($finfo);

            $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
            $nome_arquivo_novo = uniqid() . '.' . $extensao;
            $caminho_upload = 'assets/img/' . $nome_arquivo_novo;

            $permitido_extensoes = ['jpg', 'jpeg', 'png', 'gif'];
            $permitido_tipos = ['image/jpeg', 'image/png', 'image/gif'];
            $tamanho_max = 5 * 1024 * 1024; // 5MB

            if (!in_array($extensao, $permitido_extensoes)) {
                $mensagem = 'Erro: Apenas imagens JPG, JPEG, PNG e GIF são permitidas.';
                $mensagem_tipo = 'danger';
            } elseif (!in_array($tipo_arquivo, $permitido_tipos)) {
                $mensagem = 'Erro: Tipo de arquivo não permitido.';
                $mensagem_tipo = 'danger';
            } elseif ($tamanho_arquivo > $tamanho_max) {
                $mensagem = 'Erro: A imagem é muito grande (máx 5MB).';
                $mensagem_tipo = 'danger';
            } else {
                if (move_uploaded_file($arquivo_temp, $caminho_upload)) {
                    $nome_arquivo_imagem = $nome_arquivo_novo;
                } else {
                    $mensagem = 'Erro ao fazer upload da imagem.';
                    $mensagem_tipo = 'danger';
                }
            }
        }

        if (empty($mensagem)) {
            if (empty($titulo) || empty($descricao) || empty($local) || empty($data) || empty($horario) || empty($categoria)) {
                $mensagem = 'Por favor, preencha todos os campos obrigatórios.';
                $mensagem_tipo = 'danger';
            } else {
                $sql = "INSERT INTO eventos (titulo, descricao, local, data, horario, categoria, imagem, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conexao->prepare($sql);

                if ($stmt) {
                    $stmt->bind_param("sssssssi", $titulo, $descricao, $local, $data, $horario, $categoria, $nome_arquivo_imagem, $usuario_id);

                    if ($stmt->execute()) {
                        $mensagem = 'Evento cadastrado com sucesso!';
                        $mensagem_tipo = 'success';
                    } else {
                        $mensagem = 'Erro ao cadastrar evento: ' . $stmt->error;
                        $mensagem_tipo = 'danger';
                    }
                    $stmt->close();
                } else {
                    $mensagem = 'Erro interno: não foi possível preparar a consulta SQL.';
                    $mensagem_tipo = 'danger';
                }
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
    <title>Criar Evento - Eventos Estudantis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="form-container">
            <h2>Criar Novo Evento</h2>
            <?php if (!empty($mensagem)) : ?>
                <div class="alert alert-<?php echo htmlspecialchars($mensagem_tipo); ?>" role="alert">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>
            <form action="criar_evento.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título do Evento</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="local" class="form-label">Local</label>
                    <input type="text" class="form-control" id="local" name="local" required maxlength="255">
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="data" class="form-label">Data</label>
                        <input type="date" class="form-control" id="data" name="data" required>
                    </div>
                    <div class="col-md-6">
                        <label for="horario" class="form-label">Horário</label>
                        <input type="time" class="form-control" id="horario" name="horario" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoria</label>
                    <input type="text" class="form-control" id="categoria" name="categoria" required maxlength="100">
                </div>
                <div class="mb-4">
                    <label for="imagem" class="form-label">Imagem do Evento (opcional)</label>
                    <input type="file" class="form-control" id="imagem" name="imagem" accept="image/jpeg, image/png, image/gif">
                    <div class="form-text">Apenas JPG, PNG, GIF. Máximo de 5MB.</div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Cadastrar Evento</button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>