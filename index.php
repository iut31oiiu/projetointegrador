<?php
// index.php - Página Inicial: Lista de Salas

require "db_connect.php";

$querySalas = "SELECT DISTINCT nome_sala FROM patrimonio ORDER BY nome_sala ASC";
$resultSalas = [];

try {
    $stmt = $pdo->query($querySalas);
    $resultSalas = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    echo "<h1 style='color: red;'>Erro ao listar salas: </h1>" . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_lista_alunos.css"> 
    <title>Inventário - Escolha a Sala</title>
    <style>
        .lista-salas {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .sala-item {
            display: block;
            background-color: #f8f9fa;
            color: #007bff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.2em;
            border-left: 5px solid #007bff;
            transition: background-color 0.3s;
        }
        .sala-item:hover {
            background-color: #e9ecef;
            color: #0056b3;
        }
        h1 {
            text-align: center;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="lista-salas">
        <h1>Inventário de Patrimônio por Sala</h1>
        <?php if (count($resultSalas) > 0): ?>
            <?php foreach ($resultSalas as $sala): ?>
                <a href="controller_lista_sala.php?nome_sala=<?= urlencode($sala) ?>" class="sala-item">
                    <?= htmlspecialchars($sala) ?>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center;">Nenhuma sala encontrada no inventário.</p>
        <?php endif; ?>
    </div>
</body>
</html>