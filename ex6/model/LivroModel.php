<?php
session_start();

class LivroModel {
    public function __construct() {
        if (!isset($_SESSION['livros'])) {
            $_SESSION['livros'] = [
                ['id' => 0, 'titulo' => 'O Alquimista', 'autor' => 'Paulo Coelho', 'ano' => 1988],
                ['id' => 1, 'titulo' => '1984', 'autor' => 'George Orwell', 'ano' => 1949]
            ];
        }
    }

    public function listar() {
        return $_SESSION['livros'];
    }

    public function buscarPorId($id) {
        return $_SESSION['livros'][$id] ?? null;
    }

    public function salvar($dados) {
        if (isset($dados['id']) && $dados['id'] !== '') {
            $id = (int)$dados['id'];
            $_SESSION['livros'][$id] = $dados;
        } else {
            $dados['id'] = count($_SESSION['livros']);
            $_SESSION['livros'][] = $dados;
        }
    }

    public function deletar($id) {
        if (isset($_SESSION['livros'][$id])) {
            unset($_SESSION['livros'][$id]);
            $_SESSION['livros'] = array_values($_SESSION['livros']);
            foreach($_SESSION['livros'] as $key => $livro) {
                $_SESSION['livros'][$key]['id'] = $key;
            }
        }
    }
}