<?php require __DIR__ . '/../templates/header.php'; // Puxa o cabeçalho ?>

<div class="form-container">
    <h1>A U T E N T I C A Ç Ã O</h1>
    <hr>
    
    <form method="POST" action="<?php echo BASE_URL; ?>/login">
        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div>
            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required> 
        </div>
        
        [cite_start]<input type="submit" name="login" value="Login" class="btn"> 
    </form>
    <p>Não tem uma conta? [cite_start]<a href="<?php echo BASE_URL; ?>/register">Registre-se aqui</a></p>

    <?php if (isset($mensagem_erro) && $mensagem_erro): ?>
        <div class="mensagem-erro"><?php echo $mensagem_erro; ?></div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../templates/footer.php'; // Puxa o rodapé ?>