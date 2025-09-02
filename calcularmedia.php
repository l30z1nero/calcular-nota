<?php

$nota1=$_POST['nota1'];
$nota2=$_POST['nota2'];
$nota3=$_POST['nota3'];

$media = ($nota1+$nota2+$nota3)/3;

echo "Sua média é: " .$media;
echo "<br>";

if($media>=7){
    echo "Aluno(a) aprovado!";
}elseif($media<=6.9 && $media>4){
    echo "Aluno(a) em recuperação";
}else{
    echo "Aluno(a) reprovado";
}