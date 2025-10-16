<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_lista_alunos.css"> 
    <title>Patrimônio - Sala: <?= htmlspecialchars($nomeSalaAtual) ?></title>
    
    <style>
        /* Estilos do filtro e responsividade são os mesmos de antes */
        /* ... (Estilos CSS de filtros e responsividade móvel aqui) ... */
        .filtros { display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 20px; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        /* Adicionar um estilo para o botão Mover Patrimônio (Opcional) */
        .btn-mover { background-color: #ffc107; color: #333; }
        .btn-voltar-index { background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; margin-right: auto; }

        /* Estilo da Mensagem de Aviso */
        .alerta-patrimonio-movido {
            background-color: #fff3cd;
            color: #856404;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ffeeba;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .alerta-patrimonio-movido .fechar {
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            margin-left: 10px;
        }

        /* Estilos Responsivos (copie do ajuste anterior) */
        @media screen and (max-width: 768px) {
            /* ... (CSS da Tabela Responsiva aqui) ... */
        }
    </style>
</head>

<body>
    <section class="principal">
        <a href="index.php" class="btn-voltar-index">← Voltar para Lista de Salas</a>
        
        <h1 style="text-align: center;">Patrimônio na Sala: <?= htmlspecialchars($nomeSalaAtual) ?></h1>
        
        <?php 
        // Lógica da mensagem de "Patrimônio Retirado"
        if (isset($_GET['aviso_retirada']) && $_GET['aviso_retirada'] == 1 && isset($_GET['sala_origem']) && $_GET['sala_origem'] == $nomeSalaAtual) {
            $codigoMovido = htmlspecialchars($_GET['codigo_movido'] ?? 'N/A');
            $salaDestino = htmlspecialchars($_GET['sala_destino'] ?? 'Desconhecida');
            
            // A mensagem só aparece na sala de origem
            ?>
            <div class="alerta-patrimonio-movido" id="alerta-retirada">
                <span>
                    **AVISO:** Patrimônio **Cód. <?= $codigoMovido ?>** foi retirado desta sala e movido para **<?= $salaDestino ?>**.
                </span>
                <span class="fechar" onclick="document.getElementById('alerta-retirada').style.display='none';">×</span>
            </div>
        <?php } ?>

        <form method="GET" action="controller_lista_sala.php" class="filtros">
            <input type="hidden" name="nome_sala" value="<?= htmlspecialchars($nomeSalaAtual) ?>">
            
            <div>
                <label for="codigo">ID/Código:</label>
                <input type="number" id="codigo" name="codigo" value="<?= htmlspecialchars($filtros['codigo'] ?? '') ?>">
            </div>
            <button type="submit" class="btn-filtrar">Filtrar</button>
            <a href="controller_lista_sala.php?nome_sala=<?= urlencode($nomeSalaAtual) ?>" class="btn-limpar">Limpar Filtros</a>
        </form>

        <table class="principal-tabela">
            <thead>
                <th>Código</th>
                <th>Tipo</th>
                <th>Marca</th>
                <th>Ano</th>
                <th>Quantidade</th>
                <th>Ação</th>
            </thead>
            <tbody>
                <?php
                if (isset($resultListaPatrimonio) && count($resultListaPatrimonio) > 0) {
                    foreach ($resultListaPatrimonio as $patrimonio) { ?>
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