<h1>Lista de Produtos</h1>

<form method="GET" action="index.php" style="margin-bottom: 20px;">
    <input type="text" name="busca" placeholder="Buscar produto..." value="<?php echo htmlspecialchars($busca); ?>">
    <button type="submit">Pesquisar</button>
    <a href="index.php">Limpar</a>
</form>

<?php if (empty($produtos)): ?>
    <p>Nenhum produto encontrado.</p>
<?php else: ?>
    <ul>
        <?php foreach ($produtos as $p): ?>
            <li>
                <strong><?php echo $p['nome']; ?></strong> - 
                <a href="index.php?id=<?php echo $p['id']; ?>">Ver detalhes</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div style="margin-top: 20px;">
        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <a href="index.php?p=<?php echo $i; ?>&busca=<?php echo urlencode($busca); ?>" 
               style="margin-right: 10px; font-weight: <?php echo ($i == $paginaAtual) ? 'bold' : 'normal'; ?>;">
                [<?php echo $i; ?>]
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>