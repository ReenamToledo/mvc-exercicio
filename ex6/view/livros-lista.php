<!DOCTYPE html>
<html>
<head><title>Lista de Livros</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>Biblioteca MVC</h1>
    <a href="index.php?acao=novo">[+] Adicionar Novo Livro</a>
    <br><br>
    <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr style="background: #eee;">
                <th>Título</th>
                <th>Autor</th>
                <th>Ano</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livros as $l): ?>
            <tr>
                <td><?php echo $l['titulo']; ?></td>
                <td><?php echo $l['autor']; ?></td>
                <td><?php echo $l['ano']; ?></td>
                <td>
                    <a href="index.php?acao=editar&id=<?php echo $l['id']; ?>">Editar</a> | 
                    <a href="index.php?acao=deletar&id=<?php echo $l['id']; ?>" 
                       style="color: red;" onclick="return confirm('Excluir?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>