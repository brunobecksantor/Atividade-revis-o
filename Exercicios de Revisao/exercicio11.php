<?php
    class retangulo {
        private $altura;
        private $largura;

        public function __construct($altura, $largura){
            if ($largura <= 0 || $altura <= 0){
                $this -> altura = -1;
                $this -> largura = -1;
            } else {
                $this -> altura = $altura;
                $this -> largura = $largura;
            }
        }

        public function setAltura($altura){
            if ($altura <= 0){
                $this -> altura = -1;
            } else {
                $this -> altura = $altura;
            }
        }
        public function getAltura(){
            return $this -> altura;
        }

        public function setLargura($largura){
            if ($largura <= 0){
                $this -> largura = -1;
            } else {
                $this -> largura = $largura;
            }
        }
        public function getLargura(){
            return $this -> largura;
        }

        public function calcularArea(){
            if ($this -> altura == -1 || $this -> largura == -1){
                return 'Área inválida devido a dimensão inválida!';
            } else {
                return $this -> altura * $this -> largura;
            }
        }
        public function calcularPerimetro(){
            if ($this -> altura == -1 || $this -> largura == -1){
                return 'Perímetro inválido devido a dimensão inválida!';
            } else {
                return 2 * ($this -> altura + $this -> largura);
            }
        }
        public function comparar($outro){
            $area1 = $this -> calcularArea();
            $area2 = $outro -> calcularArea();

            if (!is_numeric($area1) || !is_numeric($area2)){
                return 'Comparação inválida devido a área inválida!';
            } else if ($area1 > $area2){
                return 'O retângulo 1 é maior que o retângulo 2.';
            } else if ($area1 < $area2){
                return 'O retângulo 1 é menor que o retângulo 2.';
            } else{
                return 'Os retângulos têm a mesma área.';
            }
        }
        public function exibir(){
            echo 'Altura: ' . $this -> getAltura() . '<br>';
            echo 'Largura: ' . $this -> getLargura() . '<br>';
            echo 'Área: ' . $this -> calcularArea() . '<br>';
            echo 'Perímetro: ' . $this -> calcularPerimetro() . '<br><hr>';
        }
    }

    $retangulo1 = new retangulo(5, 10);
    $retangulo1 -> exibir();
    echo '<br><hr>';
    $retangulo2 = new retangulo(10, 10);
    $retangulo2 -> exibir();
    echo '<br><hr>';
    echo $retangulo1 -> comparar($retangulo2) . '<br><hr>';
    echo '<br><hr>';
    $retangulo3 = new retangulo(-5, 10);
    $retangulo3 -> exibir();
    echo '<br><hr>';
    $retangulo4 = new retangulo(5, -10);
    $retangulo4 -> exibir();
    echo '<br><hr>';
    echo $retangulo3 -> comparar($retangulo4) . '<br><hr>';
?>