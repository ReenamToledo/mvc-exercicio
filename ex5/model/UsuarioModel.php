<?php
class UsuarioModel {
    // Array fixo simulando banco de dados
    private $usuarios = [
        ['nome' => 'Admin', 'email' => 'admin@loja.com', 'senha' => '123456'],
        ['nome' => 'João Silva', 'email' => 'joao@gmail.com', 'senha' => 'abcde'],
        ['nome' => 'Maria Souza', 'email' => 'maria@web.com', 'senha' => 'senha123']
    ];

    public function validarLogin($email, $senha) {
        foreach ($this->usuarios as $usuario) {
            if ($usuario['email'] === $email && $usuario['senha'] === $senha) {
                return $usuario; // Retorna os dados do usuário se achar
            }
        }
        return null; // Retorna nulo se falhar
    }
}