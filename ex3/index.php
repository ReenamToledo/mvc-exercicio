<?php
require_once 'controller/ProdutoController.php';

$app = new ProdutoController();

if (isset($_GET['id'])) {
    $app->detalhes($_GET['id']);
} else {
    $app->index();
}