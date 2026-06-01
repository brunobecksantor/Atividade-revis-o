<?php
class Pessoa {

    private $idade;

    public function setIdade($idade) {

        if ($idade < 0) {
            echo 'Idade invalida!';
        } else {
            $this->idade = $idade;  //não tinha o else
        }
    }
    public function getIdade() {
        return $this->idade;
    }
}

$p = new Pessoa();
$p->setIdade(-5);
echo $p->getIdade(); // agora da certo
?>
