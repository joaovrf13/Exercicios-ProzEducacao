<?php 

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $Nome = $_POST['nome'];
    $Nota1 = floatval($_POST['nota1']);
    $Nota2 = floatval($_POST['nota2']);
    $Nota3 = floatval($_POST['nota3']);

    $Media = ($Nota1 + $Nota2 + $Nota3) / 3 ;
    $MediaFormatada = number_format($Media,2);

    echo "$Nome sua média foi de: $MediaFormatada <br><br>";

    if ($Media >= 7){
        echo "Você foi aprovado! <br>";
    }
    else{
        echo "Você foi reprovado! <br> ";
    };


}
else{
echo "Nenhum dado foi enviado";
};


?>