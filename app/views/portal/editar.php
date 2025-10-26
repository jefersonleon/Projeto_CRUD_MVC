<?php require __DIR__ . '/../templates/header.php'; ?>

<div class="form-container">
    <h1>Editar Usuário</h1>
    <hr>
    
    <form method="POST" action="<?php echo BASE_URL; ?>/usuario/atualizar">
        <input type="hidden" name="id" value="<?php echo $usuario_para_editar['id']; ?>">
        
        <div>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($usuario_para_editar['nome']); ?>" required>
        </div>
        <div>
            <label>Sexo:</label>
            <input type="radio" id="masculino" name="sexo" value="M" <?php echo ($usuario_para_editar['sexo'] === 'M') ? 'checked' : ''; ?> required> 
            <label for="masculino">Masculino</label>
            <input type="radio" id="feminino" name="sexo" value="F" <?php echo ($usuario_para_editar['sexo'] === 'F') ? 'checked' : ''; ?> required> 
            <label for="feminino">Feminino</label>
        </div>
        <div>
            <label for="fone">Fone:</label>
            <input type="text" name="fone" id="fone" value="<?php echo htmlspecialchars($usuario_para_editar['fone']); ?>" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($usuario_para_editar['email']); ?>" required>
        </div>
        
        <input type="submit" value="Atualizar" class="btn">
        <a href="<?php echo BASE_URL; ?>/portal" class="btn-cancelar">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>