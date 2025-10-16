<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_lista_alunos.css"> 
    <title>Lista de Patrimônios Responsiva</title>
    
    <style>
        /* ========================================================= */
        /* ESTILOS BÁSICOS PARA O FORMULÁRIO (MANTIDOS) */
        /* ========================================================= */
        .filtros {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .filtros label {
            font-weight: bold;
        }
        .filtros input[type="text"], .filtros input[type="number"] {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .btn-filtrar, .btn-limpar {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            align-self: flex-end;
            color: white;
        }
        .btn-filtrar { background-color: #93bce7ff; }
        .btn-limpar { background-color: #dc6773ff; }
        
        /* ========================================================= */
        /* ESTILOS RESPONSIVOS PARA A TABELA */
        /* ========================================================= */

        /* 1. Mudar o display da tabela e cabeçalho para bloco em telas pequenas */
        @media screen and (max-width: 768px) {
            .principal-tabela, 
            .principal-tabela thead, 
            .principal-tabela tbody, 
            .principal-tabela th, 
            .principal-tabela td, 
            .principal-tabela tr {
                display: block;
            }
            
            /* 2. Esconder o cabeçalho da tabela tradicional */
            .principal-tabela thead {
                display: none;
            }

            /* 3. Estilizar cada linha (tr) como um cartão ou bloco */
            .principal-tabela tr {
                border: 1px solid #ccc;
                margin-bottom: 10px;
                padding: 10px;
                border-radius: 5px;
            }
            
            /* 4. Estilizar cada célula (td) */
            .principal-tabela td {
                /* Garante que o TD usa 100% da largura do TR */
                border: none;
                padding: 5px 0;
                text-align: left;
                position: relative;
                padding-left: 50%; /* Espaço para o Label */
            }

            /* 5. Criar e exibir o Label (cabeçalho da coluna) antes do conteúdo */
            .principal-tabela td:before {
                /* O atributo data-label será definido no PHP para cada TD */
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%; /* Largura fixa para o label */
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                text-align: left;
            }

            /* Ajuste específico para a coluna de Ações */
            .principal-tabela .coluna-acoes {
                padding-left: 10px;
                display: flex;
                flex-direction: column; /* Botões um abaixo do outro */
                gap: 5px;
            }
            .principal-tabela .coluna-acoes:before {
                content: "Ações"; /* Label fixo para ações */
                position: static;
                width: auto;
            }
            .principal-tabela .coluna-acoes a {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <section class="principal">
        <form method="GET" action="controller_lista_patrimonio.php" class="filtros">
            <div>
                <label for="codigo">ID/Código:</label>
                <input type="number" id="codigo" name="codigo" value="<?= htmlspecialchars($filtros['codigo'] ?? '') ?>">
            </div>
            
            <div>
                <label for="tipo">Tipo:</label>
                <input type="text" id="tipo" name="tipo" value="<?= htmlspecialchars($filtros['tipo'] ?? '') ?>">
            </div>

            <div>
                <label for="sala_origem">Sala de Origem:</label>
                <input type="text" id="sala_origem" name="sala_origem" value="<?= htmlspecialchars($filtros['sala_origem'] ?? '') ?>">
            </div>

            <div>
                <label for="nome_sala">Sala Atual:</label>
                <input type="text" id="nome_sala" name="nome_sala" value="<?= htmlspecialchars($filtros['nome_sala'] ?? '') ?>">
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
            <a href="controller_lista_patrimonio.php" class="btn-limpar">Limpar Filtros</a>
        </form>

        <table class="principal-tabela">
            <thead>
                <th>Código</th>
                <th>Tipo</th>
                <th>Marca</th>
                <th>Ano</th>
                <th>Quantidade</th>
                <th>Sala de Origem</th>
                <th>Sala Atual</th>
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
                            <td data-label="Sala de Origem"><?= htmlspecialchars($patrimonio['sala_de_origem']) ?></td>
                            <td data-label="Sala Atual"><?= htmlspecialchars($patrimonio['nome_sala']) ?></td>
                            <td class="coluna-acoes">
                                <a href="view_edita_patrimonio.php?codigo=<?= $patrimonio['codigo'] ?>" class="btn-editar">Editar</a>
                                <a href="controller_baixa_patrimonio.php?codigo=<?= $patrimonio['codigo'] ?>" class="btn-deletar">Baixar</a>
                            </td>
                        </tr>
                <?php
                    }
                } else { ?>
                    <tr>
                        <td colspan="8">Nenhum patrimônio encontrado com os filtros aplicados.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </section>
</body>

</html>