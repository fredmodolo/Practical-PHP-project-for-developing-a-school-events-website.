<?php
session_start(); 
require 'includes/config.php';

$evento = null; 

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_evento = htmlspecialchars($_GET['id']); 

    $sql = "SELECT id, titulo, descricao, local, data, horario, categoria, imagem, usuario_id FROM eventos WHERE id = ?";
    $stmt = $conexao->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id_evento); 
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $evento = $resultado->fetch_assoc();
        } else {
            $mensagem_erro = "Evento não encontrado ou ID inválido.";
        }
        $stmt->close();
    } else {
        $mensagem_erro = "Erro interno ao preparar a busca pelo evento.";
    }
} else {
    $mensagem_erro = "ID do evento não fornecido.";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($evento ? htmlspecialchars($evento['titulo']) : 'Evento Não Encontrado'); ?> - Detalhes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
    <style>
        body {
            background-color: #f8f9fa; 
        }
        .event-details-card {
            margin-top: 50px;
            margin-bottom: 50px;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .event-details-card h1 {
            color: #343a40;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .event-details-card img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .event-info p {
            margin-bottom: 10px;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        .event-info strong {
            color: #555;
            min-width: 80px; 
            display: inline-block;
        }
        .event-description {
            margin-top: 25px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .event-description p {
            font-size: 1.1rem;
            color: #333;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="event-details-card">
            <?php if ($evento) :  ?>
                <h1 class="text-center"><?php echo htmlspecialchars($evento['titulo']); ?></h1>

                <div class="row">
                    <div class="col-md-6 text-center">
                        <?php if (!empty($evento['imagem'])) : ?>
                            <img src="assets/img/<?php echo htmlspecialchars($evento['imagem']); ?>" class="img-fluid" alt="Imagem do evento <?php echo htmlspecialchars($evento['titulo']); ?>">
                        <?php else : ?>
                            <img src="assets/img/default.jpg" class="img-fluid" alt="Imagem padrão do evento">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 event-info">
                        <p><strong>Local:</strong> <?php echo htmlspecialchars($evento['local']); ?></p>
                        <p><strong>Data:</strong> <?php echo date('d/m/Y', strtotime($evento['data'])); ?></p>
                        <p><strong>Horário:</strong> <?php echo htmlspecialchars($evento['horario']); ?></p>
                        <p><strong>Categoria:</strong> <?php echo htmlspecialchars($evento['categoria']); ?></p>
                        
                        <?php ?>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $evento['usuario_id']) : ?>
                            <div class="mt-4">
                                <a href="editar_evento.php?id=<?php echo htmlspecialchars($evento['id']); ?>" class="btn btn-warning me-2">Editar Evento</a>
                                <a href="deletar_evento.php?id=<?php echo htmlspecialchars($evento['id']); ?>" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este evento?');">Excluir Evento</a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4">
                             <a href="index.php" class="btn btn-secondary">Voltar para Eventos Públicos</a>
                        </div>
                    </div>
                </div>

                <div class="event-description">
                    <h3>Descrição do Evento</h3>
                    <p><?php echo nl2br(htmlspecialchars($evento['descricao'])); ?></p> </div>

            <?php else : ?>
                <div class="alert alert-warning text-center" role="alert">
                    <?php echo $mensagem_erro; ?>
                </div>
                <div class="text-center">
                    <a href="index.php" class="btn btn-primary">Voltar para a página inicial</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>