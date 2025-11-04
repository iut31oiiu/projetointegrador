<?php
// index.php - Página Inicial: Lista de Salas

require "db_connect.php";

$querySalas = "SELECT DISTINCT nome_sala FROM patrimonio ORDER BY nome_sala ASC";
$resultSalas = [];
$errorMessage = null;

try {
    $stmt = $pdo->query($querySalas);
    $resultSalas = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $errorMessage = "<h1 style='color: red;'>Erro ao listar salas: </h1>" . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
    <title>Inventário - Escolha a Sala</title>
</head>
<body>
    <div class="lista-salas">
        <h1>Inventário de Patrimônio por Sala</h1>
        
        <?php if (isset($errorMessage)): ?>
            <?= $errorMessage ?>
        <?php elseif (count($resultSalas) > 0): ?>
            <?php foreach ($resultSalas as $sala): ?>
                <a href="controller_lista_sala.php?nome_sala=<?= urlencode($sala) ?>" class="sala-item">
                    <?= htmlspecialchars($sala) ?>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma sala encontrada no inventário.</p>
        <?php endif; ?>
    </div>
</body>
</html>