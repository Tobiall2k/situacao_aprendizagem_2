<?php

class Aluno {
    private string $nome;
    private float $nota1;
    private float $nota2;

    public function __construct($nome, $nota1, $nota2){
        $this->nome = $nome;
        $this->nota1 = $nota1;
        $this->nota2 = $nota2;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getNota1(){
        return $this->nota1;
    }

    public function getNota2(){
        return $this->nota2;
    }

    public function calcularMedia(){
        return $media = ($this->nota1 + $this->nota2) / 2;
    }

    public function verificarSituacao(){
        if ($this->calcularMedia() > 6) {
            return "Aprovado";
        } else {
            return "Reprovado";
        }
    }
}

?>