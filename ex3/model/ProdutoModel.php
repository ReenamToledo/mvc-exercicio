<?php
class ProdutoModel {
    private $produtos = [
        ['id' => 1, 'nome' => 'Teclado Mecânico', 'preco' => 250.00],
        ['id' => 2, 'nome' => 'Mouse Gamer', 'preco' => 120.00],
        ['id' => 3, 'nome' => 'Monitor 24"', 'preco' => 850.00],
        ['id' => 4, 'nome' => 'Headset USB', 'preco' => 180.00],
        ['id' => 5, 'nome' => 'Webcam HD', 'preco' => 150.00],
    ];

    public function listarTodos() {
        return $this->produtos;
    }

    public function buscarPorId($id) {
        foreach ($this->produtos as $p) {
            if ($p['id'] == $id) return $p;
        }
        return null;
    }
}