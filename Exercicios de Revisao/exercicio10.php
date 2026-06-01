<?php
    class aluno {
        private $nome;
        private $nota1;
        private $nota2;

        public function __construct($nome, $nota1, $nota2){
            $this -> setNome($nome);
            $this -> setNota1($nota1);
            $this -> setNota2($nota2);
        }

        public function setNome($nome){
            if (empty($nome)){
                $this -> nome = 'Nome inválido!';
            } else {
                $this -> nome = $nome;
            }
        }

        public function getNome(){
            return $this -> nome;
        }

        public function setNota1($nota1){
            if ($nota1 < 0 || $nota1 > 10){
                $this -> nota1 = 'Nota inválida!';
            } else {
                $this -> nota1 = $nota1;
            }
        }

        public function getNota1(){
            return $this -> nota1;
        }

        public function setNota2($nota2){
            if ($nota2 < 0 || $nota2 > 10){
                $this -> nota2 = 'Nota inválida!';
            } else {
                $this -> nota2 = $nota2;
            }
        }

        public function getNota2(){
            return $this -> nota2;
        }

        public function calcularMedia(){
            if (!is_numeric($this->nota1) || !is_numeric($this->nota2)){
                return 'Média inválida devido a nota inválida!';
            } else {
                return ($this->nota1 + $this->nota2) / 2;
            }
        }

        public function situacao(){
            $media = $this -> calcularMedia();

            if (!is_numeric($media)){
                return 'Situação indefinida.';
            }

            if ($media >= 5){
                return 'Aprovado';
            } else {
                return 'Reprovado';
            }
        }
        public function exibir(){
            echo 'Nome: ' . $this -> getNome() . '<br>';
            echo 'Nota 1: ' . $this -> getNota1() . '<br>';
            echo 'Nota 2: ' . $this -> getNota2() . '<br>';

            $media = $this -> calcularMedia();
            if (is_numeric($media)){
                echo 'Média: ' . number_format($media, 2, ',', '.') . '<br>';
            } else {
                echo 'Média: ' . $media . '<br>';
            }
            echo 'Situação: ' . $this -> situacao() . '<br><hr>';
        }
    }

    $aluno1 = new aluno('Bruno', 10, 10);
    $aluno1 -> exibir();
    echo '<br><hr>';
    $aluno2 = new aluno('Lorenzo', 4, 5);
    $aluno2 -> exibir();
    echo '<br><hr>';
    $aluno3 = new aluno('Theo', 11, 10);
    $aluno3 -> exibir();
?>