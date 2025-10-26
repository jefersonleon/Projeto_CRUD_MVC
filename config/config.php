<?php
// config/config.php

// Ativa exibição de erros (REMOVA em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Caminho CORRETO para o Database.php
// config/ está no mesmo nível de app/, então subimos uma pasta e entramos em app/models/
require_once __DIR__ . "/../app/models/Database.php";

// Cria a instância da conexão
$database = new Database();
$db = $database->getConnection();

// Verifica se a conexão foi estabelecida
if (!$db) {
    die("❌ ERRO: Não foi possível conectar ao banco de dados.");
}
?>