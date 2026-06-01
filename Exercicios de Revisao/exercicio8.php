<<?php 
    class Livro {

        private $titulo;
        private $autor;
        private $paginas;

        public function __construct($titulo, $autor, $paginas){
            $this -> setTitulo($titulo);
            $this -> setAutor($autor);
            $this -> setPaginas($paginas);
        }

        public function setTitulo($titulo){
            if (empty($titulo)){
                $this -> titulo = 'sem título!';
            } else {
                $this -> titulo = $titulo;
            }
        }

        public function getTitulo(){
            return $this -> titulo;
        }

        public function setAutor($autor){
            if (empty($autor)){
                $this -> autor = 'sem autor!';
            } else {
                $this -> autor = $autor;
            }
        }

        public function getAutor(){
            return $this -> autor;
        }

        public function setPaginas($paginas){
            if ($paginas <= 0){
                $this -> paginas = 'quantidade de páginas inválidas!';
            } else {
                $this -> paginas = $paginas;
            }
        }

        public function getPaginas(){
            return $this -> paginas;
        }

        public function exibir(){
            echo 'Título: ' . $this -> getTitulo() . '<br>';
            echo 'Autor: ' . $this -> getAutor() . '<br>';
            echo 'Páginas: ' . $this -> getPaginas() . '<br><hr>';
        }
    }

    $livro1 = new Livro('Hobbit', 'Tolkien', 235);
    $livro1 -> exibir();
    $livro2 = new Livro('Pequeno Príncipe', 'Saint-Exupéry', -235);
    $livro2 -> exibir();
?>