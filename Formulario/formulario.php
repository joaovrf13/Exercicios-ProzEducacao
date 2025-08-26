<?php 


//verifica se os dados foram enviados via post
if($_SERVER["REQUEST_METHOD"] == "POST"){

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

echo "<h2>Dados Cadastrais</h2>";
echo "Seu nome: $nome <br>";
echo "Seu email: $email <br>"; 
echo "Seu telefone: $telefone <br>";
 
    
}
else{
    echo "Nenhum dado foi enviado";
};



?>