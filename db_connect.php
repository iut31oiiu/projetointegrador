<?php
// db_connect.php 
$usuario_bd = 'root';
$senha_bd = 'root'; // Sua senha de BD
$nome_bd = 'sge'; 

try {
    $pdo = new PDO("mysql: host=127.0.0.1; port=3306; dbname=$nome_bd", "$usuario_bd", "$senha_bd");

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    //echo "<h1>Conexão Estabelecida com SGE.</h1>";
} catch (PDOException $e) {
    echo "<h1 style='color: red;'>Error na Conexão com o BD SGE: </h1>" . $e->getMessage();
    exit; 
}