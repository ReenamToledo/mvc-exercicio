<!DOCTYPE html>
<html>
<head><title>Bem-vindo</title></head>
<body style="font-family: sans-serif; padding: 20px; background-color: #f0f8ff;">
    <h1>Olá, <?php echo $usuarioLogado['nome']; ?>! 👋</h1>
    <p>Você foi autenticado com sucesso no sistema.</p>
    <p><strong>Seu e-mail:</strong> <?php echo $usuarioLogado['email']; ?></p>
    <br>
    <a href="index.php">Sair / Voltar</a>
</body>
</html>