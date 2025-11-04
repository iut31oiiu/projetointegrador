<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
    <title>Patrimônio - Sala: <?= htmlspecialchars($nomeSalaAtual) ?></title>
</head>

<body>
    <section class="principal">
        
        <a href="index.php" class="btn-voltar-index">← Voltar para Salas</a>

        <h1>Inventário da Sala: <?= htmlspecialchars($nomeSalaAtual) ?></h1>
        
        <?php 
        // Verifica se existe o aviso de retirada para exibir a notificação
        if (isset($_GET['aviso_retirada']) && $_GET['aviso_retirada'] == 1) {
            $codigo = htmlspecialchars($_GET['codigo_movido'] ?? 'Patrimônio');
            $novaSala = htmlspecialchars($_GET['sala_destino'] ?? 'desconhecida');
            ?>
            <div class="alerta-patrimonio-movido">
                Patrimônio **(Cód. <?= $codigo ?>)** movido com sucesso para a sala: **<?= $novaSala ?>**.
                <span class="fechar" onclick="this.parentElement.style.display='none';">x</span>
            </div>
        <?php } ?>

        <form method="GET" class="filtros">
            <input type="hidden" name="nome_sala" value="<?= htmlspecialchars($nomeSalaAtual) ?>">

            <div>
                <label for="codigo">Código:</label>
                <input type="number" id="codigo" name="codigo" value="<?= htmlspecialchars($filtros['codigo'] ?? '') ?>">
            </div>
            
            <div>
                <label for="tipo">Tipo:</label>
                <input type="text" id="tipo" name="tipo" value="<?= htmlspecialchars($filtros['tipo'] ?? '') ?>">
            </div>
            
            <div>
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" value="<?= htmlspecialchars($filtros['marca'] ?? '') ?>">
            </div>
            
            <div>
                <label for="ano">Ano:</label>
                <input type="number" id="ano" name="ano" value="<?= htmlspecialchars($filtros['ano'] ?? '') ?>">
            </div>
            
            <button type="submit" class="btn-filtrar">Filtrar</button>
            <a href="controller_lista_sala.php?nome_sala=<?= urlencode($nomeSalaAtual) ?>" class="btn-limpar">Limpar Filtros</a>
        </form>


        <table class="principal-tabela">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Tipo</th>
                    <th>Marca</th>
                    <th>Ano</th>
                    <th>Quantidade</th>
                    <th class="coluna-acoes">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($resultPatrimonio)) {
                    foreach ($resultPatrimonio as $patrimonio) { ?>
                        <tr>
                            <td data-label="Código"><?= htmlspecialchars($patrimonio['codigo']) ?></td>
                            <td data-label="Tipo"><?= htmlspecialchars($patrimonio['tipo']) ?></td>
                            <td data-label="Marca"><?= htmlspecialchars($patrimonio['marca']) ?></td>
                            <td data-label="Ano"><?= htmlspecialchars($patrimonio['ano']) ?></td>
                            <td data-label="Quantidade"><?= htmlspecialchars($patrimonio['quantidade']) ?></td>
                            <td class="coluna-acoes">
                                <a href="view_edita_patrimonio.php?codigo=<?= $patrimonio['codigo'] ?>" class="btn-editar">Editar</a>
                                <a href="controller_baixa_patrimonio.php?codigo=<?= $patrimonio['codigo'] ?>" class="btn-deletar">Baixar</a>
                                
                                <a href="view_move_patrimonio.php?codigo=<?= $patrimonio['codigo'] ?>&sala_origem=<?= urlencode($nomeSalaAtual) ?>" class="btn-mover">Mover</a>
                            </td>
                        </tr>
                <?php
                    }
                } else { ?>
                    <tr>
                        <td colspan="6">Nenhum patrimônio encontrado nesta sala com os filtros aplicados.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </section>
</body>

</html>