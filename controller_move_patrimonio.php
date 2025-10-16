<?php
// controller_move_patrimonio.php - Processa a mudança de sala

require "db_connect.php"; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido. Use o formulário de movimento.");
}

$codigo = $_POST['codigo'] ?? null;
$salaOrigem = $_POST['sala_origem'] ?? null;
$novaSala = $_POST['nova_sala'] ?? null;

if (!$codigo || !$salaOrigem || !$novaSala) {
    die("Erro: Dados incompletos para mover o patrimônio.");
}

// 1. Prepara a query de atualização
$queryUpdate = "UPDATE patrimonio SET nome_sala = :nova_sala WHERE codigo = :codigo";

try {
    $stmt = $pdo->prepare($queryUpdate);
    $stmt->bindValue(':nova_sala', $novaSala);
    $stmt->bindValue(':codigo', $codigo);
    $stmt->execute();
    
    // 2. Redireciona para a Sala de Origem, INCLUINDO A MENSAGEM DE AVISO
    // O aviso_retirada=1 e os dados do movimento são passados na URL (GET)
    $redirectURL = "controller_lista_sala.php?nome_sala=" . urlencode($salaOrigem) . 
                   "&aviso_retirada=1" . 
                   "&codigo_movido=" . urlencode($codigo) . 
                   "&sala_destino=" . urlencode($novaSala);
                   
    header("Location: " . $redirectURL);
    exit;

} catch (PDOException $e) {
    echo "<h1 style='color: red;'>Erro ao Mover Patrimônio: </h1>" . $e->getMessage();
    // Em caso de erro, redireciona de volta sem aviso
    header("Location: controller_lista_sala.php?nome_sala=" . urlencode($salaOrigem));
    exit;
}