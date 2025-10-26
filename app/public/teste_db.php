<?php
// Teste de conexão com o banco de dados
// Acesse: http://localhost/Projeto_CRUD_MVC/public/teste_db.php

require_once __DIR__ . '/../config/config.php';

if ($db) {
    echo "✅ Conexão com o banco de dados estabelecida com sucesso!";
    
    // Testa se a tabela existe
    try {
        $stmt = $db->query("SELECT COUNT(*) FROM usuarios");
        $count = $stmt->fetchColumn();
        echo "<br>✅ Tabela 'usuarios' encontrada com $count registro(s).";
    } catch (PDOException $e) {
        echo "<br>❌ Erro ao acessar a tabela 'usuarios': " . $e->getMessage();
        echo "<br>Execute o SQL de criação da tabela!";
    }
} else {
    echo "❌ Falha na conexão com o banco de dados.";
}
?>