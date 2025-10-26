<?php require __DIR__ . '/../templates/header.php'; ?>

<div class="form-container">
    <h1>Adicionar Novo Usuário</h1> 
    <hr>
    
    <form method="POST" action="<?php echo BASE_URL; ?>/register">
        <div>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>
        </div>
        <div>
            <label>Sexo:</label>
            <input type="radio" id="masculino" name="sexo" value="M" required> <label for="masculino">Masculino</label> 
            <input type="radio" id="feminino" name="sexo" value="F" required> <label for="feminino">Feminino</label>
        </div>
        <div>
            <label for="fone">Fone:</label>
            <input type="text" name="fone" id="fone" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div>
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required>
        </div>
        
        <input type="submit" value="Adicionar" class="btn">
    </form>
    <p>Já tem uma conta? <a href="<?php echo BASE_URL; ?>/login">Voltar ao Login</a></p>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>