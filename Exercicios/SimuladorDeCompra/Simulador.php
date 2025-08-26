<?php 

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $NomeProduto = $_POST['nomeproduto'];
        $Quantidade = intval($_POST['quantidade']);
        $Preco = floatval($_POST['preco']);

        $ValorTotalCompra = $Quantidade * $Preco;

        echo " Nome do produto: $NomeProduto <br> <br>" .
              "Quantidade: $Quantidade <br> <br>" .
              "Preço unitario: $Preco<br> <br>" .
              "Valor total: $ValorTotalCompra   <br><br>";        

    }
    else{
    echo "Nenhum dado foi enviado";
    };

?>