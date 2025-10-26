<?php
// app/models/Usuario.php

class Usuario {
    private $conn; 
    private $table_name = "usuarios"; 

    public function __construct($db) { 
        $this->conn = $db; 
    }

    // Método para REGISTRAR (C do CRUD)
    public function registrar($nome, $sexo, $fone, $email, $senha) {
        $query = "INSERT INTO " . $this->table_name . " (nome, sexo, fone, email, senha) VALUES (?, ?, ?, ?, ?)"; 
        $stmt = $this->conn->prepare($query); 
        
        // Criptografa a senha! Nunca salve senhas em texto puro.
        $hashed_password = password_hash($senha, PASSWORD_BCRYPT);
        
        $stmt->execute([$nome, $sexo, $fone, $email, $hashed_password]);
        return $stmt; 
    }
    
    // Método para LOGIN
    public function login($email, $senha) { 
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verifica se o usuário existe e se a senha está correta
        if ($usuario && password_verify($senha, $usuario['senha'])) { 
            return $usuario;
        }
        return false;
    }

    // Método para LER (R do CRUD)
    public function ler() { 
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute(); 
        return $stmt; 
    }
    // Método para LER POR ID (R do CRUD)
    public function lerPorId($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Método para ATUALIZAR (U do CRUD)
    public function atualizar($id, $nome, $sexo, $fone, $email) { 
        $query = "UPDATE " . $this->table_name . " SET nome = ?, sexo = ?, fone = ?, email = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nome, $sexo, $fone, $email, $id]);
        return $stmt;
    }

    // Método para DELETAR (D do CRUD)
    public function deletar($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt;
    }
}
?>