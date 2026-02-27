<?php
// view_move_patrimonio.php - Formulário para escolher a sala de destino

require "db_connect.php";

$codigo = $_GET['codigo'] ?? null;
$salaOrigem = $_GET['sala_origem'] ?? null;

if (!$codigo || !$salaOrigem) {
    die("Erro: Código do patrimônio ou Sala de Origem não fornecidos.");
}

// Busca todas as salas (excluindo a atual, se possível, ou listando todas)
$querySalas = "SELECT DISTINCT nome_sala FROM patrimonio ORDER BY nome_sala ASC";
$resultSalas = [];
try {
    $stmt = $pdo->query($querySalas);
    $resultSalas = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    die("<h1 style='color: red;'>Erro ao listar salas: </h1>" . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mover Patrimônio Cód. <?= htmlspecialchars($codigo) ?></title>
</head>
<body>
    <section class="principal">
        
        <a href="controller_lista_sala.php?nome_sala=<?= urlencode($salaOrigem) ?>" class="btn-voltar-index">← Voltar para Sala <?= htmlspecialchars($salaOrigem) ?></a>

        <div class="container-mover">
            <h1>Mover Patrimônio (Cód. <?= htmlspecialchars($codigo) ?>)</h1>
            <p>Sala Atual: <strong><?= htmlspecialchars($salaOrigem) ?></strong></p>

            <form method="POST" action="controller_move_patrimonio.php">
                <input type="hidden" name="codigo" value="<?= htmlspecialchars($codigo) ?>">
                <input type="hidden" name="sala_origem" value="<?= htmlspecialchars($salaOrigem) ?>">

                <label for="nova_sala">Mover para qual Sala?</label>
                <select name="nova_sala" id="nova_sala" required>
                    <?php foreach ($resultSalas as $sala): ?>
                        <?php if ($sala != $salaOrigem): // Opcional: não listar a sala de origem ?>
                            <option value="<?= htmlspecialchars($sala) ?>">
                                <?= htmlspecialchars($sala) ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                
                <button type="submit" class="btn-filtrar" style="width: 100%; margin-top: 20px;">
                    Confirmar Movimento
                </button>
            </form>
        </div>
    </section>
</body>
</html>