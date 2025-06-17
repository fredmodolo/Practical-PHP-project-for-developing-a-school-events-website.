<?php
session_start();
require 'includes/config.php';
$eventos_carrossel = [];
$sql = "SELECT id, titulo, descricao, local, data, horario, categoria, imagem FROM eventos ORDER BY data DESC, horario DESC";
$resultado = $conexao->query($sql);
if ($resultado) {
    while ($evento = $resultado->fetch_assoc()) {
        $eventos_carrossel[] = $evento;
    }
} else {
    echo "Erro ao buscar eventos: " . $conexao->error;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mural de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <?php include 'includes/header.php';?>
    <div class="container mt-4">
        <h1 class="mb-4 text-center">Eventos Públicos</h1>
        <?php if (!empty($eventos_carrossel)) : ?>
            <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    $chunks = array_chunk($eventos_carrossel, 3);
                    $primeiro_item = true; 
                    foreach ($chunks as $chunk) :
                    ?>
                        <div class="carousel-item <?php echo $primeiro_item ? 'active' : ''; ?>">
                            <div class="row row-cols-1 row-cols-md-3 g-4">
                                <?php foreach ($chunk as $evento) : ?>
                                    <div class="col">
                                        <div class="card h-100">
                                        <?php if (!empty($evento['imagem'])) : ?>
                                            <img src="assets/img/<?php echo htmlspecialchars($evento['imagem']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($evento['titulo']); ?>">
                                            <?php else : ?>   <img src="assets/img/default.jpg" class="card-img-top" alt="Imagem padrão do evento">
                                                <?php endif; ?>
                                            <div class="card-body">
                                                <h5 class="card-title"><?php echo htmlspecialchars($evento['titulo']); ?></h5>
                                                <p class="card-text">
                                                    <strong>Local:</strong> <?php echo htmlspecialchars($evento['local']); ?><br>
                                                    <strong>Data:</strong> <?php echo date('d/m/Y', strtotime($evento['data'])); ?><br>
                                                    <strong>Horário:</strong> <?php echo htmlspecialchars($evento['horario']); ?><br>
                                                    <strong>Categoria:</strong> <?php echo htmlspecialchars($evento['categoria']); ?>
                                                </p>
                                                <a href="evento.php?id=<?php echo htmlspecialchars($evento['id']); ?>" class="btn btn-primary mt-auto">Saiba Mais</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php
                        $primeiro_item = false; 
                    endforeach;
                    ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Próximo</span>
                </button>
            </div>
        <?php else : ?>
            <p class="text-center alert alert-info">Nenhum evento cadastrado ainda.</p>
        <?php endif; ?>
    </div>
    <?php
    include 'includes/footer.php';
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>