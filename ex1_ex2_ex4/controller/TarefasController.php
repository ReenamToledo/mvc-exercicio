<?php
require_once 'model/Tarefas.php';

class TarefaController {
    private $model;

    public function __construct() {
        $this->model = new TarefaModel();
    }

    public function index() {
        // Lógica para ADICIONAR
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nome'])) {
            $this->model->adicionar($_POST['nome']);
            header("Location: index.php");
            exit;
        }

        // Lógica para EXCLUIR UNITÁRIO
        if (isset($_GET['excluir'])) {
            $id = (int)$_GET['excluir'];
            $this->model->excluir($id);
            header("Location: index.php");
            exit;
        }

        // Lógica para LIMPAR TUDO
        if (isset($_GET['limpar'])) {
            $this->model->limparTudo();
            header("Location: index.php");
            exit;
        }

        // Dentro do método index(), adicione:
        if (isset($_GET['concluir'])) {
             $id = (int)$_GET['concluir'];
             $this->model->concluir($id);
              header("Location: index.php");
              exit;
        }

        // Busca os dados e chama a View
        $tarefas = $this->model->getTodas();
        require 'view/tarefas-lista.php';
    }
}