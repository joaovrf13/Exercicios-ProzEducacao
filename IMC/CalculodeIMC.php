<?php

//imc = peso / (altura * altura)
$peso = floatval(value: $_POST['peso']);
$altura = floatval(value: $_POST['altura']);
$imc = $peso / ($altura * $altura);

if ($imc <= 18.5){
    echo" Abaixo do peso";
}
elseif($imc >= 18.5 && $imc <= 24.9){
    echo "Peso normal";
} 
elseif($imc >= 25 && $imc <= 29.9){
    echo "Sobrepeso";
}
elseif($imc >= 30 && $imc <= 34.9){
    echo "Obesidade grau I";
}
elseif($imc >= 35 && $imc <=39.9){
    echo "Obesidade grau II (Severo)";
}
else{
    echo "Obesidade grau III (Mórbida)";
}

?>