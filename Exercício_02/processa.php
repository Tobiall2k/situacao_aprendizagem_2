<?php

require_once "Ingresso.php";

$nome = $_POST['nome'];
$quantidade = $_POST['quantidade'];
$tipo = $_POST['tipo'];
$preco = $_POST['preco'];

if (!$quantidade){
    exit ("Quantidade não pode ser vazia");
}

if ($tipo == "inteira"){
    $ingresso = new Inteira($preco, $quantidade);
    echo "Nome Cliente: ". $nome ." | Quantidade de Ingressos: ". $ingresso->getQuantidade() ." | Tipo de Ingresso: ". ucfirst($tipo) ." | Valor Total: R$". number_format($ingresso->calcularTotal(), 2, ",",".") .""; 
} elseif ($tipo == "meia"){
    $ingresso = new Meia($preco, $quantidade);
    echo "Nome Cliente: ". $nome ." | Quantidade de Ingressos: ". $ingresso->getQuantidade() ." | Tipo de Ingresso: ". ucfirst($tipo) ." | Valor Total: R$". number_format($ingresso->calcularTotal(), 2, ",",".") ."";
} else {
    $ingresso = new Promocional($preco, $quantidade);
    echo "Nome Cliente: ". $nome ." | Quantidade de Ingressos: ". $ingresso->getQuantidade() ." | Tipo de Ingresso: ". ucfirst($tipo) ." | Valor Total: R$". number_format($ingresso->calcularTotal(), 2, ",",".") ."";
}

?>