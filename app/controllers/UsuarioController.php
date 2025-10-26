<?php
// app/controllers/UsuarioController.php

class UsuarioController {
    private $usuarioModel;

    public function __construct($usuarioModel) {
        $this->usuarioModel = $usuarioModel;
        // PROTEÇÃO: Verifica se o usuário está logado
        $this->verificarLogin();
    }

    private function verificarLogin() {
        if (!isset($_SESSION['usuario_id'])) { 
            header('Location: ' . BASE_URL . '/login'); 
            exit();
        }
    }
    
    // Função para saudação (só uma graça)
    private function saudacao() { 
        $hora = date('H'); 
        if ($hora >= 6 && $hora < 12) return "Bom dia"; 
        if ($hora >= 12 && $hora < 18) return "Boa tarde"; 
        return "Boa noite"; 
    }

    // Método INDEX (O "Portal" - exibe a lista de usuários)
    public function index() {
        // 1. Pede ao Model os dados do usuário logado (para o "Olá, Nome")
        $dados_usuario = $this->usuarioModel->lerPorId($_SESSION['usuario_id']);
        $nome_usuario = $dados_usuario['nome'];
        $saudacao = $this->saudacao();
        
        // 2. Pede ao Model TODOS os usuários para listar na tabela
        $dados_tabela = $this->usuarioModel->ler();

        // 3. Chama o "Designer" (View) e entrega os dados para ele
        $titulo_pagina = 'Portal';
        require __DIR__ . '/../views/portal/index.php';
    }

    // Método DELETAR
    public function deletar($id) {
        $this->usuarioModel->deletar($id);
        header('Location: ' . BASE_URL . '/portal');
        exit();
    }

    // Método EDITAR (Mostra o formulário de edição)
    public function editar($id) {
        // 1. Pede ao Model os dados APENAS do usuário com este $id
        $usuario_para_editar = $this->usuarioModel->lerPorId($id);
        
        // 2. Chama a View de edição e entrega os dados
        $titulo_pagina = 'Editar Usuário';
        require __DIR__ . '/../views/portal/editar.php';
    }

    // Método ATUALIZAR (Processa o formulário de edição)
    public function atualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
            // 1. Pede ao Model para atualizar os dados
            $this->usuarioModel->atualizar(
                $_POST['id'], 
                $_POST['nome'],
                $_POST['sexo'],
                $_POST['fone'], 
                $_POST['email'] 
            );
            // 2. Redireciona de volta para o portal
            header('Location: ' . BASE_URL . '/portal');
            exit();
        }
    }
}
?>