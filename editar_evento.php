<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require 'includes/config.php';

$mensagem = '';
$mensagem_tipo = '';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id_evento_a_editar = htmlspecialchars($_GET['id']);
$dados_evento = [];

$sql_busca_evento = "SELECT id, titulo, descricao, local, data, horario, categoria, imagem, usuario_id FROM eventos WHERE id = ?";
$stmt_busca = $conexao->prepare($sql_busca_evento);

if ($stmt_busca) {
    $stmt_busca->bind_param("i", $id_evento_a_editar);
    $stmt_busca->execute();
    $resultado_busca = $stmt_busca->get_result();

    if ($resultado_busca->num_rows === 1) {
        $dados_evento = $resultado_busca->fetch_assoc();

        if ($dados_evento['usuario_id'] != $_SESSION['user_id']) {
            header('Location: dashboard.php');
            exit();
        }
    } else {
        header('Location: dashboard.php');
        exit();
    }
    $stmt_busca->close();
} else {
    $mensagem = 'Erro interno ao preparar busca do evento.';
    $mensagem_tipo = 'danger';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $mensagem = 'Erro de validação CSRF.';
        $mensagem_tipo = 'danger';
    } else {
        $titulo_novo = trim($_POST['titulo']);
        $descricao_nova = trim($_POST['descricao']);
        $local_novo = trim($_POST['local']);
        $data_nova = $_POST['data'];
        $horario_novo = $_POST['horario'];
        $categoria_nova = trim($_POST['categoria']);
        $imagem_existente = $_POST['imagem_existente'] ?? null;
        $nome_arquivo_imagem = $imagem_existente;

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
                $mensagem = 'Erro: Apenas imagens JPG, JPEG, PNG e GIF são permitidas para o upload.';
                $mensagem_tipo = 'danger';
            } elseif (!in_array($tipo_arquivo, $permitido_tipos)) {
                $mensagem = 'Erro: Tipo de arquivo não permitido.';
                $mensagem_tipo = 'danger';
            } elseif ($tamanho_arquivo > $tamanho_max) {
                $mensagem = 'Erro: A nova imagem é muito grande (máx 5MB).';
                $mensagem_tipo = 'danger';
            } else {
                if (move_uploaded_file($arquivo_temp, $caminho_upload)) {
                    if ($imagem_existente && file_exists('assets/img/' . $imagem_existente)) {
                        unlink('assets/img/' . $imagem_existente);
                    }
                    $nome_arquivo_imagem = $nome_arquivo_novo;
                } else {
                    $mensagem = 'Erro ao fazer upload da nova imagem.';
                    $mensagem_tipo = 'danger';
                }
            }
        } elseif (isset($_POST['remover_imagem']) && $_POST['remover_imagem'] === 'sim') {
            if ($imagem_existente && file_exists('assets/img/' . $imagem_existente)) {
                unlink('assets/img/' . $imagem_existente);
            }
            $nome_arquivo_imagem = null;
        }

        if (empty($mensagem)) {
            if (empty($titulo_novo) || empty($descricao_nova) || empty($local_novo) || empty($data_nova) || empty($horario_novo) || empty($categoria_nova)) {
                $mensagem = 'Por favor, preencha todos os campos obrigatórios.';
                $mensagem_tipo = 'danger';
            } else {
                $sql_update = "UPDATE eventos SET titulo = ?, descricao = ?, local = ?, data = ?, horario = ?, categoria = ?, imagem = ? WHERE id = ? AND usuario_id = ?";
                $stmt_update = $conexao->prepare($sql_update);

                if ($stmt_update) {
                    $stmt_update->bind_param(
                        "sssssssi",
                        $titulo_novo,
                        $descricao_nova,
                        $local_novo,
                        $data_nova,
                        $horario_novo,
                        $categoria_nova,
                        $nome_arquivo_imagem,
                        $id_evento_a_editar,
                        $_SESSION['user_id']
                    );

                    if ($stmt_update->execute()) {
                        $mensagem = 'Evento atualizado com sucesso!';
                        $mensagem_tipo = 'success';
                        $dados_evento['titulo'] = $titulo_novo;
                        $dados_evento['descricao'] = $descricao_nova;
                        $dados_evento['local'] = $local_novo;
                        $dados_evento['data'] = $data_nova;
                        $dados_evento['horario'] = $horario_novo;
                        $dados_evento['categoria'] = $categoria_nova;
                        $dados_evento['imagem'] = $nome_arquivo_imagem;
                    } else {
                        $mensagem = 'Erro ao atualizar evento: ' . $stmt_update->error;
                        $mensagem_tipo = 'danger';
                    }
                    $stmt_update->close();
                } else {
                    $mensagem = 'Erro interno: não foi possível preparar a consulta de atualização.';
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
    <title>Editar Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="criar_eventos.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="form-container">
            <h2>Editar Evento</h2>
            <?php if (!empty($mensagem)) : ?>
                <div class="alert alert-<?php echo htmlspecialchars($mensagem_tipo); ?>" role="alert">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>
            <form action="editar_evento.php?id=<?php echo htmlspecialchars($dados_evento['id']); ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título do Evento</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($dados_evento['titulo'] ?? ''); ?>" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="4" required><?php echo htmlspecialchars($dados_evento['descricao'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="local" class="form-label">Local</label>
                    <input type="text" class="form-control" id="local" name="local" value="<?php echo htmlspecialchars($dados_evento['local'] ?? ''); ?>" required maxlength="255">
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="data" class="form-label">Data</label>
                        <input type="date" class="form-control" id="data" name="data" value="<?php echo htmlspecialchars($dados_evento['data'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="horario" class="form-label">Horário</label>
                        <input type="time" class="form-control" id="horario" name="horario" value="<?php echo htmlspecialchars($dados_evento['horario'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoria</label>
                    <input type="text" class="form-control" id="categoria" name="categoria" value="<?php echo htmlspecialchars($dados_evento['categoria'] ?? ''); ?>" required maxlength="100">
                </div>
                <div class="mb-4">
                    <label for="imagem" class="form-label">Imagem do Evento</label>
                    <?php if (!empty($dados_evento['imagem'])) : ?>
                        <div class="mb-2">
                            <img src="assets/img/<?php echo htmlspecialchars($dados_evento['imagem']); ?>" alt="Imagem atual" style="max-width: 200px; height: auto;">
                            <p class="mt-1">Imagem atual: <?php echo htmlspecialchars($dados_evento['imagem']); ?></p>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="remover_imagem" name="remover_imagem" value="sim">
                            <label class="form-check-label" for="remover_imagem">
                                Remover imagem atual
                            </label>
                        </div>
                        <input type="hidden" name="imagem_existente" value="<?php echo htmlspecialchars($dados_evento['imagem']); ?>">
                    <?php else : ?>
                        <p>Nenhuma imagem cadastrada.</p>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="imagem" name="imagem" accept="image/jpeg, image/png, image/gif">
                    <div class="form-text">Envie uma nova imagem (opcional). Apenas JPG, PNG, GIF. Máximo de 5MB.</div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    <a href="dashboard.php" class="btn btn-secondary mt-2">Voltar ao Painel</a>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>