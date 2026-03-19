<!DOCTYPE html>
<html>
<head><title>Formulário de Livro</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1><?php echo isset($livro) ? 'Editar Livro' : 'Novo Livro'; ?></h1>
    <form method="POST" action="index.php?acao=<?php echo isset($livro) ? 'editar' : 'novo'; ?>">
        <input type="hidden" name="id" value="<?php echo $livro['id'] ?? ''; ?>">
        
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?php echo $livro['titulo'] ?? ''; ?>" required><br><br>
        
        <label>Autor:</label><br>
        <input type="text" name="autor" value="<?php echo $livro['autor'] ?? ''; ?>" required><br><br>
        
        <label>Ano:</label><br>
        <input type="number" name="ano" value="<?php echo $livro['ano'] ?? ''; ?>" required><br><br>
        
        <button type="submit">Salvar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>