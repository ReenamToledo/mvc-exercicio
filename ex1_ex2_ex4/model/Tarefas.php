<?php
session_start();

class TarefaModel {
    public function __construct() {
        if (!isset($_SESSION['tarefas'])) {
            $_SESSION['tarefas'] = [
                ["nome" => "Estudar MVC", "status" => "Pendente"],
                ["nome" => "Praticar PHP", "status" => "Em andamento"],
                ["nome" => "Finalizar exercício", "status" => "Concluído"]
            ];
        }
    }

    public function getTodas() {
        return $_SESSION['tarefas'];
    }

    public function adicionar($nome) {
        $_SESSION['tarefas'][] = ["nome" => $nome, "status" => "Pendente"];
    }

    public function excluir($id) {
        if (isset($_SESSION['tarefas'][$id])) {
            unset($_SESSION['tarefas'][$id]);
            $_SESSION['tarefas'] = array_values($_SESSION['tarefas']);
        }
    }

    public function limparTudo() {
        $_SESSION['tarefas'] = [];
    }

    // Adicione este método dentro da classe TarefaModel
    public function concluir($id) {
        if (isset($_SESSION['tarefas'][$id])) {
            $_SESSION['tarefas'][$id]['status'] = "Concluído";
        }
    }
}