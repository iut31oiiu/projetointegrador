<?php
// controller_lista_sala.php - Controla a listagem e filtros DE UMA SALA

require "db_connect.php"; 

$filtros = [];
$whereClauses = [];
$params = [];
$nomeSalaAtual = null; // Para guardar o nome da sala que está sendo listada

// 1. O NOME DA SALA É OBRIGATÓRIO
if (empty($_GET['nome_sala'])) {
    // Redireciona para a lista de salas se o parâmetro nome_sala estiver ausente
    header("Location: index.php");
    exit;
}

$nomeSalaAtual = trim($_GET['nome_sala']);
// Filtro obrigatório: o patrimônio deve pertencer à sala atual
$whereClauses[] = "nome_sala = :nome_sala_atual";
$params[':nome_sala_atual'] = $nomeSalaAtual;
$filtros['nome_sala'] = $nomeSalaAtual; 

// 2. Coleta e sanitiza os filtros adicionais (Código, Tipo, Marca, Ano)

if (!empty($_GET['codigo'])) {
    $codigo = trim($_GET['codigo']);
    if (is_numeric($codigo)) {
        $whereClauses[] = "codigo = :codigo";
        $params[':codigo'] = $codigo;
        $filtros['codigo'] = $codigo;
    }
}
// Repetir a lógica de filtro para Tipo, Marca e Ano...
if (!empty($_GET['tipo'])) {
    $tipo = trim($_GET['tipo']);
    $whereClauses[] = "tipo LIKE :tipo";
    $params[':tipo'] = "%" . $tipo . "%";
    $filtros['tipo'] = $tipo;
}
if (!empty($_GET['marca'])) {
    $marca = trim($_GET['marca']);
    $whereClauses[] = "marca LIKE :marca";
    $params[':marca'] = "%" . $marca . "%";
    $filtros['marca'] = $marca;
}
if (!empty($_GET['ano'])) {
    $ano = trim($_GET['ano']);
    if (is_numeric($ano)) {
        $whereClauses[] = "ano = :ano";
        $params[':ano'] = $ano;
        $filtros['ano'] = $ano;
    }
}


// 3. Monta e executa a consulta SQL
$selecionaPatrimonio = "SELECT * FROM patrimonio";

if (!empty($whereClauses)) {
    $selecionaPatrimonio .= " WHERE " . implode(" AND ", $whereClauses);
}

$selecionaPatrimonio .= " ORDER BY codigo ASC"; 

try {
    $stmt = $pdo->prepare($selecionaPatrimonio);
    $stmt->execute($params);
    // CORRIGIDO: Agora usa $resultPatrimonio
    $resultPatrimonio = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<h1 style='color: red;'>Erro na Consulta: </h1>" . $e->getMessage();
    $resultPatrimonio = [];
}

// 4. Inclui a View para exibir os resultados
include_once('view_lista_sala.php');