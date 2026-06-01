<?php

    class funcionario {

        private $nome;
        private $cargo;
        private $salario;

        public function __construct($nome, $cargo, $salario){
            $this -> setNome($nome);
            $this -> setCargo($cargo);
            $this -> setSalario($salario);
        }

        public function setNome($nome){
            if (empty($nome)){
                $this -> nome = -1;
            } else {
                $this -> nome = $nome;
            }
        }
        public function getNome(){
            return $this -> nome;
        }

        public function setCargo($cargo){
            if (empty($cargo)){
                $this -> cargo = -1;
            } else {
                $this -> cargo = $cargo;
            }
        }
        public function getCargo(){
            return $this -> cargo;
        }

        public function setSalario($salario){
            if ($salario <= 0){
                $this -> salario = -1;
            } else {
                $this -> salario = $salario;
            }
        }
        public function getSalario(){
            return $this -> salario;
        }

        public function aumentarSalario($percentual){
            if ($percentual <= 0){
                echo 'Percentual de aumento inválido!';
            } else if ($this -> salario == -1){
                echo 'Salário inválido, não é possível aplicar aumento!';
            } else{
                $aumento = $this -> salario * ($percentual / 100);
                $this -> salario += $aumento;
                echo 'Salário aumentado em ' . $percentual . '%. Novo salário: R$' . number_format($this -> getSalario(), 2, ',', '.') . '<br><hr>';
            }
        }

        public function exibir(){
            echo 'Nome: ' . $this -> getNome() . '<br>';
            echo 'Cargo: ' . $this -> getCargo() . '<br>';
            if ($this -> salario == -1){
                echo 'Salário: Salário inválido!<br><hr>';
            } else {
                echo 'Salário: R$' . number_format($this -> getSalario(), 2, ',', '.') . '<br><hr>';
            }
        }
    }

    $funcionario1 = new funcionario('Bruno', 'Técnico em Informatica', 10000);
    $funcionario1 -> exibir();
    echo '<hr>';
    $funcionario1 -> aumentarSalario(500);
?>