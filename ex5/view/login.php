<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Acesse sua conta</h2>
    
    <?php if (isset($erro)): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <input type="email" name="email" placeholder="E-mail" required><br><br>
        <input type="password" name="senha" placeholder="Senha" required><br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>