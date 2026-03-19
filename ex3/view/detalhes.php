<h1>Detalhes do Produto</h1>
<?php if ($produto): ?>
    <p>ID: <?php echo $produto['id']; ?></p>
    <p>Nome: <?php echo $produto['nome']; ?></p>
    <p>Preço: R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
<?php else: ?>
    <p>Produto não encontrado.</p>
<?php endif; ?>
<a href="index.php">Voltar</a>