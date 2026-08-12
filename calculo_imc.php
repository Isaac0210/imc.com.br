<?php
$nome = $_POST[("nome")];
$idade = $_POST[("idade")];
$altura = $_POST[("altura")];
$peso = $_POST[("peso")];

$imc = ($peso / ($altura**2));

echo "$nome você está com $idade anos e seu IMC é: ". (int)$imc;

if ($imc <= 18.5){
    echo(" Você está abaixo do peso normal");
}   
elseif ($imc  >= 18.5 && $imc <= 24.9){
    echo(" Você está com o peso normal");
}   
elseif ($imc  >= 25 && $imc  <= 29.9){
    echo(" Você está com excesso de peso");
}   
elseif ($imc  >= 30 && $imc <= 34.9){
    echo(" Você está com obesidade classe 1");
}   
elseif ($imc  >= 35 && $imc <= 39.9){
    echo(" Você está com obesidade classe 2");
}   
elseif ($imc <= 40){
    echo(" Você está com obesidade classe 3");
}