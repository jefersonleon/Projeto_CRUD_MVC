<?php
// app/controllers/AuthController.php

class AuthController {
    private $usuarioModel;

    public function __construct($usuarioModel) {
        $this->usuarioModel = $usuarioModel;
    }

    // Método LOGIN: Exibe a página de login e processa o formulário
    public function login() {
        $mensagem_erro = '';
        
        // 2. Se o formulário foi enviado (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
            $email = $_POST['email']; 
            $senha = $_POST['senha'];
            
            // 3. Pede ao "Operário" (Model) para verificar
            if ($dados_usuario = $this->usuarioModel->login($email, $senha)) {
                // 4. Deu certo! Guarda na sessão e redireciona
                $_SESSION['usuario_id'] = $dados_usuario['id']; 
                header('Location: ' . BASE_URL . '/portal');
                exit();
            } else {
                $mensagem_erro = "Credenciais inválidas!";
            }
        }
        
        // 1. Se não for POST (ou se o login falhar), apenas mostra a View
        $titulo_pagina = 'Login';
        require __DIR__ . '/../views/auth/login.php';
    }

    // Método REGISTER: Exibe e processa o registro
    public function register() {
        // 2. Se o formulário foi enviado (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
            // 3. Pede ao "Operário" (Model) para registrar
            $this->usuarioModel->registrar(
                $_POST['nome'], 
                $_POST['sexo'],
                $_POST['fone'], 
                $_POST['email'], 
                $_POST['senha']
            );
            
            // 4. Deu certo! Redireciona para o login
            header('Location: ' . BASE_URL . '/login');
            exit();
        }

        // 1. Se não for POST, apenas mostra a View
        $titulo_pagina = 'Registrar Novo Usuário';
        require __DIR__ . '/../views/auth/registrar.php';
    }

    // Método LOGOUT
    public function logout() {
        session_destroy(); 
        header('Location: ' . BASE_URL . '/login');
        exit();
    }
}
?>