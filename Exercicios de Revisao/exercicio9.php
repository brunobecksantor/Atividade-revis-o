<?php

    class contaBancaria {
        private $titular;
        private $saldo;

        public function __construct($titular, $saldo = 0){
            $this -> setTitular($titular);
            $this -> setSaldo($saldo);
        }

        public function setTitular($titular){
            if (empty($titular)){
                $this -> titular = 'Titular inválido!';
            } else {
                $this -> titular = $titular;
            }
        }

        public function getTitular(){
            return $this -> titular;
        }

        public function setSaldo($saldo){
            if (!is_numeric($saldo) || $saldo < 0){
                $this -> saldo = 'Saldo inválido!';
            } else {
                $this -> saldo = $saldo;
            }
        }

        public function getSaldo(){
            return $this -> saldo;
        }

        public function exibir(){
            echo 'Titular: ' . $this -> getTitular() . '<br>';
            echo 'Saldo: R$' . number_format($this -> getSaldo(), 2, ',', '.') . '<br><hr>';
        }

        public function depositar($valor){
            if ($valor <= 0){
                echo 'depósito inválido!';
            } else {
                $this -> saldo += $valor;
                echo 'Depósito de R$' . number_format($valor, 2, ',', '.') . ' deposito bem sucedido! <br> Novo saldo: R$' . number_format($this -> getSaldo(), 2, ',', '.') . '<br><hr>';
            }
        }

        public function sacar($valor){
            if ($valor <= 0){
                echo 'saque inválido!';
            } else if ($valor > $this -> saldo){
                echo 'Saldo insuficiente para saque!';
            } else {
                $this -> saldo -= $valor;
                echo 'Saque de R$' . number_format($valor, 2, ',', '.') . ' saque bem sucedido! <br> saldo: R$' . number_format($this -> getSaldo(), 2, ',', '.') . '<br><hr>';
            }
        }
    }

    $conta1 = new contaBancaria('Bruno');
    $conta1 -> exibir();
    $conta1 -> depositar(235);
    $conta1 -> sacar(144);
    echo '<br><hr>';
    $conta2 = new contaBancaria('Felipe');
    $conta2 -> exibir();
    $conta2 -> depositar(169);
    $conta2 -> sacar(196);
?>