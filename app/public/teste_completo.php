<?php
// public/teste_completo.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🍎 Diagnóstico para Mac/MAMP</h2>";
echo "<hr>";

// 1. Informações do PHP
echo "<h3>1. Ambiente</h3>";
echo "PHP: " . phpversion() . "<br>";
echo "Sistema: " . PHP_OS . "<br>";
echo "Documento atual: " . __FILE__ . "<br>";
echo "Diretório atual: " . __DIR__ . "<br><br>";

// 2. Testa caminhos dos arquivos
echo "<h3>2. Verificação de Arquivos</h3>";

$arquivos = [
    'config.php' => __DIR__ . '/../config/config.php',
    'Database.php' => __DIR__ . '/../app/models/Database.php',
    'Usuario.php' => __DIR__ . '/../app/models/Usuario.php',
    'AuthController.php' => __DIR__ . '/../app/controllers/AuthController.php',
    'UsuarioController.php' => __DIR__ . '/../app/controllers/UsuarioController.php',
    'login.php' => __DIR__ . '/../app/views/auth/login.php',
    'registrar.php' => __DIR__ . '/../app/views/auth/registrar.php',
    'portal/index.php' => __DIR__ . '/../app/views/portal/index.php',
    'portal/editar.php' => __DIR__ . '/../app/views/portal/editar.php',
];

$todos_ok = true;
foreach ($arquivos as $nome => $caminho) {
    if (file_exists($caminho)) {
        echo "✅ $nome<br>";
    } else {
        echo "❌ $nome - <small>$caminho</small><br>";
        $todos_ok = false;
    }
}
echo "<br>";

if (!$todos_ok) {
    die("<h3>❌ Corrija os arquivos faltantes antes de continuar.</h3>");
}

// 3. Testa conexão com banco
echo "<h3>3. Banco de Dados</h3>";

require_once __DIR__ . '/../config/config.php';

if ($db) {
    echo "✅ Conexão estabelecida!<br><br>";
    
    // Testa tabela
    try {
        $stmt = $db->query("SELECT COUNT(*) FROM usuarios");
        $count = $stmt->fetchColumn();
        echo "✅ Tabela 'usuarios' OK ($count registros)<br><br>";
        
        echo "<h3>✅ SISTEMA PRONTO!</h3>";
        echo "<p><strong>Acesse:</strong></p>";
        echo "<ul>";
        echo "<li><a href='http://localhost:8888/Projeto_CRUD_MVC/public/'>Com porta :8888</a></li>";
        echo "<li><a href='http://localhost/Projeto_CRUD_MVC/public/'>Sem porta</a></li>";
        echo "</ul>";
        
    } catch (PDOException $e) {
        echo "❌ Tabela não encontrada: " . $e->getMessage() . "<br><br>";
        echo "<h3>Execute no phpMyAdmin:</h3>";
        echo "<pre style='background:#f4f4f4;padding:10px;'>";
        echo "CREATE DATABASE IF NOT EXISTS bdcrud;\n";
        echo "USE bdcrud;\n\n";
        echo "CREATE TABLE usuarios (\n";
        echo "  id INT AUTO_INCREMENT PRIMARY KEY,\n";
        echo "  nome VARCHAR(255) NOT NULL,\n";
        echo "  sexo CHAR(1) NOT NULL,\n";
        echo "  fone VARCHAR(15) NOT NULL,\n";
        echo "  email VARCHAR(100) NOT NULL UNIQUE,\n";
        echo "  senha VARCHAR(255) NOT NULL\n";
        echo ");";
        echo "</pre>";
    }
}
?>