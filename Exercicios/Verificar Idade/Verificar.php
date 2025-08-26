<?php 

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $Nome = $_POST['nome'];
        $idade = intval($_POST['idade']);

        if ($idade >= 18){
            echo"$Nome é maior de idade!";
        }
        else {
            echo "$Nome é menor de idade! ";
        }
    }
    else{
         echo "Nenhum dado foi enviado";
    }



?>