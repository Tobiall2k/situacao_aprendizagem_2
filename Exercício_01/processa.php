<?php

require_once "Aluno.php";

$nome = $_POST['nome'];
$nota1 = $_POST['nota1'];
$nota2 = $_POST['nota2'];

$aluno = new Aluno($nome, $nota1, $nota2);
$aluno->calcularMedia();
$aluno->verificarSituacao();
echo "Nome: ". $aluno->getNome() ." | Nota 1: ". $aluno->getNota1() ." | Nota 2: ".  $aluno->getNota2() ." | Média: ". $aluno->calcularMedia() ." | Situação: ". $aluno->verificarSituacao() ."";
?>

