<?php

abstract class Ingresso {
    protected float $preco;
    private int $quantidade;

    public function __construct($preco, $quantidade){
        $this->quantidade = $quantidade;
        $this->preco = $preco;
    }

    public function getQuantidade(){
        return $this->quantidade;
    }

    abstract function calcularTotal();
}

class Inteira extends Ingresso{

    public function __construct($preco, $quantidade){
        parent::__construct($preco, $quantidade);
    }

    public function calcularTotal(){
        return $this->preco * $this->getQuantidade();
    }
}

class Meia extends Ingresso{

    public function __construct($preco, $quantidade){
        parent::__construct($preco, $quantidade);
    }

    public function calcularTotal(){
        $desconto = ($this->preco * $this->getQuantidade()) * 0.5;

        return $total = ($this->preco * $this->getQuantidade()) - $desconto;
    }
}

class Promocional extends Ingresso{

    public function __construct($preco, $quantidade){
        parent::__construct($preco, $quantidade);
    }

    public function calcularTotal(){
        $desconto = ($this->preco * $this->getQuantidade()) * 0.2;

        return $total = ($this->preco * $this->getQuantidade()) - $desconto;
    }
}

?>