<?php 

    if ($_SERVER["REQUEST_METHOD"] = "POST"){

        $Nome = $_POST['nome'];
        $Email = $_POST['email'];
        $Senha = $_POST['senha'];

        echo "Cadastro confirmado!<br>";

        echo"O seu nome: $Nome e seu e-mai: $Email foram cadastrados com sucesso!";


    }
    else{
         echo "Nenhum dado foi enviado";
    }







?>