<?php
require_once dirname(__DIR__) . '/model/LivroModel.php';

class LivroController {
    private $model;

    public function __construct() {
        $this->model = new LivroModel();
    }

    public function listar() {
        $livros = $this->model->listar();
        require_once dirname(__DIR__) . '/view/livros-lista.php';
    }

    public function criar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->salvar($_POST);
            header('Location: index.php');
            exit;
        }
        require_once dirname(__DIR__) . '/view/livros-form.php';
    }

    public function editar($id) {
        $livro = $this->model->buscarPorId($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->salvar($_POST);
            header('Location: index.php');
            exit;
        }
        require_once dirname(__DIR__) . '/view/livros-form.php';
    }

    public function deletar($id) {
        $this->model->deletar($id);
        header('Location: index.php');
        exit;
    }
}