<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tarefas MVC</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>Minhas Tarefas</h1>

    <ul>
        <?php foreach ($tarefas as $index => $t): ?>
            <li style="margin-bottom: 10px;">
                <strong><?php echo $t['nome']; ?></strong> - 
                <i><?php echo $t['status']; ?></i>
                
                <a href="index.php?excluir=<?php echo $index; ?>" 
                   style="color: red; margin-left: 10px; text-decoration: none;"
                   onclick="return confirm('Apagar esta tarefa?')">
                   [Excluir]
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <hr>

    <h3>Nova Tarefa</h3>
    <form method="POST" action="index.php">
        <input type="text" name="nome" placeholder="Digite a tarefa..." required>
        <button type="submit">Adicionar</button>
    </form>

    <br>

    <?php if (count($tarefas) > 0): ?>
        <form action="index.php" method="GET">
            <button type="submit" name="limpar" value="1" 
                    style="background: #ff4d4d; color: white; border: none; padding: 8px; cursor: pointer;"
                    onclick="return confirm('Deseja apagar TUDO?')">
                Limpar Lista Inteira
            </button>
        </form>
    <?php endif; ?>

    <?php foreach ($tarefas as $index => $t): ?>
    <li style="margin-bottom: 10px;">
        <strong><?php echo $t['nome']; ?></strong> - 
        <i><?php echo $t['status']; ?></i>
        
        <?php if ($t['status'] !== 'Concluído'): ?>
            <a href="index.php?concluir=<?php echo $index; ?>" 
               style="color: green; margin-left: 10px; text-decoration: none;">
               [Concluir]
            </a>
        <?php endif; ?>

        <a href="index.php?excluir=<?php echo $index; ?>" 
           style="color: red; margin-left: 10px; text-decoration: none;"
           onclick="return confirm('Apagar esta tarefa?')">
           [Excluir]
        </a>
    </li>
<?php endforeach; ?>

</body>
</html>