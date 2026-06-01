<?php
    class temperatura {
        private $celsius;

        public function __construct($celsius){
            $this -> setCelsius($celsius);
        }

        public function setCelsius($celsius){
            if (!is_numeric($celsius)){
                $this -> celsius = 'Temperatura inválida!';
            } else {
                $this -> celsius = $celsius;
            }
        }

        public function getCelsius(){
            return $this -> celsius;
        }

        public function converterFahrenheit(){
            if (!is_numeric($this->celsius)){
                return 'Não é possível converter devido a temperatura inválida!';
            } else {
                return ($this->celsius * 9/5) + 32;
            }
        }
        public function converterKelvin(){
            if (!is_numeric($this -> celsius)){
                return 'Não é possível converter devido a temperatura inválida!';
            } else {
                return $this -> celsius + 273.15;
            }
        }
        public function exibir(){
            echo 'Celsius: ' . $this -> getCelsius() . '<br>';
            echo 'Fahrenheit: ' . $this -> converterFahrenheit() . '<br>';
            echo 'Kelvin: ' . $this -> converterKelvin() . '<br>';
        }
    }

    $temp1 = new temperatura(0);
    $temp1 -> exibir();
    echo '<br><hr>';
    $temp2 = new temperatura(99);
    $temp2 -> exibir();
    echo '<br><hr>';
    $temp3 = new temperatura(45);
    $temp3 -> exibir();
?>