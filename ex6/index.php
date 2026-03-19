<?php
require_once 'controller/LivroController.php';

$controller = new LivroController();
$acao = $_GET['acao'] ?? 'listar';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($acao) {
    case 'novo':
        $controller->criar();
        break;
    case 'editar':
        $controller->editar($id);
        break;
    case 'deletar':
        $controller->deletar($id);
        break;
    default:
        $controller->listar();
        break;
}