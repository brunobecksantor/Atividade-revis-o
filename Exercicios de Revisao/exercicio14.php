<?php
    class estoque {

        private $produtos = [];

        public function addProduto($nome, $quantidade){
            $this -> produtos[] = [
                'nome' => $nome,
                'qtd' => $quantidade
            ];
        }

        public function listarProdutos(){
            foreach($this -> produtos as $p){
                echo 'Produto: ' . $p['nome'] . '<br>';
                echo 'Quantidade: ' . $p['qtd'] . '<br><hr>';
            }
        }

        public function totalItens(){
            $t = 0;
            foreach($this -> produtos as $p){
                $t += $p['qtd'];
            }
            return $t;
        }
    }

    $estoque = new estoque();
    $estoque -> addProduto('Batata', 225);
    $estoque -> addProduto('Tomate', 256);
    $estoque -> addProduto('Abacate', 289);
    $estoque -> listarProdutos();
    echo 'Total de itens: ' . $estoque -> totalItens();
?>