<?php
// controller_lista_patrimonio.php

// Inclui o arquivo de conexão
require "db_connect.php"; 

$filtros = [];
$whereClauses = [];
$params = [];

// 1. Coleta e sanitiza os filtros (ID, Tipo, Sala de Origem, Sala Atual, Marca, Ano)

// Filtro por Código (ID)
if (!empty($_GET['codigo'])) {
    $codigo = trim($_GET['codigo']);
    if (is_numeric($codigo)) {
        $whereClauses[] = "codigo = :codigo";
        $params[':codigo'] = $codigo;
        $filtros['codigo'] = $codigo;
    }
}

// Filtro por Tipo
if (!empty($_GET['tipo'])) {
    $tipo = trim($_GET['tipo']);
    $whereClauses[] = "tipo LIKE :tipo";
    $params[':tipo'] = "%" . $tipo . "%";
    $filtros['tipo'] = $tipo;
}

// Filtro por Sala de Origem
if (!empty($_GET['sala_origem'])) {
    $sala_origem = trim($_GET['sala_origem']);
    $whereClauses[] = "sala_de_origem LIKE :sala_origem";
    $params[':sala_origem'] = "%" . $sala_origem . "%";
    $filtros['sala_origem'] = $sala_origem;
}

// Filtro por Sala Atual (nome_sala)
if (!empty($_GET['nome_sala'])) {
    $nome_sala = trim($_GET['nome_sala']);
    $whereClauses[] = "nome_sala LIKE :nome_sala";
    $params[':nome_sala'] = "%" . $nome_sala . "%";
    $filtros['nome_sala'] = $nome_sala;
}

// Filtro por Marca
if (!empty($_GET['marca'])) {
    $marca = trim($_GET['marca']);
    $whereClauses[] = "marca LIKE :marca";
    $params[':marca'] = "%" . $marca . "%";
    $filtros['marca'] = $marca;
}

// Filtro por Ano
if (!empty($_GET['ano'])) {
    $ano = trim($_GET['ano']);
    if (is_numeric($ano)) {
        $whereClauses[] = "ano = :ano";
        $params[':ano'] = $ano;
        $filtros['ano'] = $ano;
    }
}


// 2. Monta a consulta SQL
$selecionaPatrimonio = "SELECT * FROM patrimonio";

if (!empty($whereClauses)) {
    $selecionaPatrimonio .= " WHERE " . implode(" AND ", $whereClauses);
}

// Ordena a lista
$selecionaPatrimonio .= " ORDER BY codigo ASC"; 

// 3. Executa a consulta
try {
    $stmt = $pdo->prepare($selecionaPatrimonio);
    $stmt->execute($params);
    // CORRIGIDO: Agora usa $resultPatrimonio
    $resultPatrimonio = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Em caso de erro na consulta
    echo "<h1 style='color: red;'>Erro na Consulta: </h1>" . $e->getMessage();
    $resultPatrimonio = [];
}

// 4. Inclui a View para exibir os resultados
include_once('view_lista_patrimonio.php');