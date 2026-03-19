<?php
require_once 'model/UsuarioModel.php';

class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function index() {
        $erro = null;
        $usuarioLogado = null;

        // Verifica se o formulário foi enviado via POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            $usuarioLogado = $this->model->validarLogin($email, $senha);

            if (!$usuarioLogado) {
                $erro = "E-mail ou senha incorretos!";
            }
        }

        // Se o usuário estiver logado, mostra boas-vindas. Se não, mostra login.
        if ($usuarioLogado) {
            require 'view/boas-vindas.php';
        } else {
            require 'view/login.php';
        }
    }
}