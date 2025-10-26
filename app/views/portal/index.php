<?php
/*
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start(); // Inicia a sessão para lembrarmos do login

// Define uma constante com a URL base do nosso projeto
// ATENÇÃO: Mude 'Projeto_CRUD_MVC' se o nome da sua pasta for diferente
define('BASE_URL', '/Projeto_CRUD_MVC/public');

// 1. Carrega a configuração (que cria a variável $db)
require_once __DIR__ . '/../config/config.php';

// 2. Carrega os "Operários" (Models)
require_once __DIR__ . '/../app/models/Usuario.php';

// 3. Carrega os "Gerentes" (Controllers) - (Vamos criá-los no próximo passo)
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/UsuarioController.php';

// 4. Instancia nossos operários e gerentes
$usuarioModel = new Usuario($db); // Entrega a conexão $db para o Model
$authController = new AuthController($usuarioModel);
$usuarioController = new UsuarioController($usuarioModel);

// 5. O Roteamento: Decide qual "Gerente" chamar
// Pega a rota da URL. Ex: /login, /portal, /usuario/editar/5
$route = $_GET['route'] ?? 'login'; // Se nada for digitado, vai para 'login'
$parts = explode('/', $route);

$controller = $parts[0]; // 'login', 'portal', 'usuario'
$action = $parts[1] ?? 'index'; // 'index', 'editar', 'deletar'
$id = $parts[2] ?? null; // o '5' em /usuario/editar/5

// 6. O "Telefonista": Chama o Gerente (Controller) e o Método (Ação) corretos
switch ($controller) {
    case 'login':
        $authController->login(); 
        break;
    case 'register':
        $authController->register(); 
        break;
    case 'logout':
        $authController->logout(); 
        break;
    case 'portal':
        $usuarioController->index();
        break;
    case 'usuario': // Ações de CRUD
        if ($action === 'editar' && $id) {
            $usuarioController->editar($id);
        } elseif ($action === 'atualizar') {
            $usuarioController->atualizar();
        } elseif ($action === 'deletar' && $id) {
            $usuarioController->deletar($id); 
        } else {
            header('Location: ' . BASE_URL . '/portal');
        }
        break;
    default:
        $authController->login();
        break;
}
        */

session_start();

// Para MAMP, geralmente SEM a porta na URL base
define('BASE_URL', '/Projeto_CRUD_MVC/public');

// 1. Carrega a configuração
require_once __DIR__ . '/../config/config.php';

// 2. Carrega os Models
require_once __DIR__ . '/../app/models/Usuario.php';

// 3. Carrega os Controllers
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/UsuarioController.php';

// 4. Instancia Models e Controllers
$usuarioModel = new Usuario($db);
$authController = new AuthController($usuarioModel);
$usuarioController = new UsuarioController($usuarioModel);

// 5. Roteamento
$route = $_GET['route'] ?? 'login';
$parts = explode('/', $route);

$controller = $parts[0];
$action = $parts[1] ?? 'index';
$id = $parts[2] ?? null;

// 6. Switch de rotas
switch ($controller) {
    case 'login':
        $authController->login();
        break;
        
    case 'register':
        $authController->register();
        break;
        
    case 'logout':
        $authController->logout();
        break;
        
    case 'portal':
        $usuarioController->index();
        break;
        
    case 'usuario':
        if ($action === 'editar' && $id) {
            $usuarioController->editar($id);
        } elseif ($action === 'atualizar') {
            $usuarioController->atualizar();
        } elseif ($action === 'deletar' && $id) {
            $usuarioController->deletar($id);
        } else {
            header('Location: ' . BASE_URL . '/portal');
        }
        break;
        
    default:
        $authController->login();
        break;
}
?>