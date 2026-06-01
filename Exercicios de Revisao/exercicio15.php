<?php
    class contato {

        private $nome;
        private $telefone;

        public function __construct($nome, $telefone){
            $this -> nome = $nome;
            $this -> telefone = $telefone;
        }

        public function getNome(){
            return $this -> nome;
        }

        public function getTelefone(){
            return $this -> telefone;
        }
    }

    class agenda{

        private $contatos = [];

        public function addContato($nome, $telefone){
            $c = new contato($nome, $telefone);
            $this -> contatos[] = $c;
        }
        public function listar(){
            foreach($this -> contatos as $c){
                echo 'Nome: ' . $c -> getNome() . '<br>';
                echo 'Telefone: ' . $c -> getTelefone() . '<br><hr>';
            }
        }
    }

    $agenda = new agenda();
    $agenda -> addContato('Bruno', '12544-8100');
    $agenda -> addContato('Lorenzo', '321-123');
    $agenda -> addContato('Felipe', '1029-3847');
    $agenda -> listar();

?>