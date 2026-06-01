<?php

class Produto {
    private $nome;
    private $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }
    public function getNome(){
        return $this -> nome; // faltava o return pro nome ter valor
    }

}

$p = new Produto('Teclado', 150.00);
echo $p->getNome(); // não tinha a função antes
?>