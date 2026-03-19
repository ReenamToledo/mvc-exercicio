<?php
require_once 'model/ProdutoModel.php';

class ProdutoController {
    private $model;

    public function __construct() {
        $this->model = new ProdutoModel();
    }

    public function index() {
        $todosProdutos = $this->model->listarTodos();
        
        // 1. Lógica de Busca
        $busca = $_GET['busca'] ?? '';
        if ($busca !== '') {
            $todosProdutos = array_filter($todosProdutos, function($p) use ($busca) {
                return stripos($p['nome'], $busca) !== false;
            });
        }

        // 2. Lógica de Paginação
        $itensPorPagina = 3;
        $totalProdutos = count($todosProdutos);
        $totalPaginas = ceil($totalProdutos / $itensPorPagina);
        
        $paginaAtual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($paginaAtual < 1) $paginaAtual = 1;

        $offset = ($paginaAtual - 1) * $itensPorPagina;
        
        // "Corta" o array para mostrar apenas os 3 da página
        $produtos = array_slice($todosProdutos, $offset, $itensPorPagina);

        include 'view/lista.php';
    }

    public function detalhes($id) {
        $produto = $this->model->buscarPorId($id);
        include 'view/detalhes.php';
    }
}