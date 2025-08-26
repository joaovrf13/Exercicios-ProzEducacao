<?php 

    if ($_SERVER["REQUEST_METHOD"] = "POST"){
    
    $Usuario = $_POST['usuario'];
    $Senha = $_POST['senha'];

    $UsuarioLogin = "joao@joao";
    $SenhaLogin = "joao";
    if ($UsuarioLogin == $Usuario && $SenhaLogin == $Senha){
        
        echo"Login realizado com sucesso!";
    }
    else{
        echo "Usuário ou senha incorretos";
    }
}
else{
    echo "Nenhum dado foi enviado";
}
?>