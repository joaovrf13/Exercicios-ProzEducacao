<?php 


/*Criar um sistema de reserva de Hotel 

Nome: 
Numero de Hospedes 
Chekin
Check out



*/ 

/*Programa que cadastra chekin e chekout de hotel*/
$Nome = $_POST["nome"];
$NumHospedes = intval($_POST["numHospedes"]);
$Chekin = $_POST["chekin"];
$Chekout = $_POST["chekout"];

    
    if( $Chekout <= $Chekin ) {
    
    echo "Erro ao fazer o cadastro!";
    }

    else{
        echo "Reserva feita com sucesso! <br><br>";
        echo "Bem Vindo:  $Nome <br>" ;
        echo "Sua reserva de " . $NumHospedes . " pessoas foi feita com sucesso!";
    };

 


?>