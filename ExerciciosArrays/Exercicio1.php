<?php 

//01
$cidades = ["Belo Horizonte", "Ouro Preto", "Pieade", "Ponte Nova", "Diamantina"];

echo $cidades[0] . " e " . $cidades[4] . "<br>";


//02
$numeros = [10 , 20, 30, 40, 50];
$soma = array_sum($numeros);
echo $soma . "<br>";
$media = $soma / 5;
echo $media . "<br>";

//03
$numeros2 = [7,9,2,3,4,3];

$maior = max($numeros2);
$menor = min($numeros2);

echo "O maior número é o $maior e o menor número é o $menor <br>";

//04

$aluno = [
    "nome" => "Adriano",
    "idade"=> "33",
    "curso" => "PHP"
];

echo "O aluno " . $aluno['nome'] . " tem " . $aluno['idade'] . " anos e estuda " . $aluno['curso'] . "<br>" ;

//05
$produtos =[
    "Arroz"=> "25.90",
    "Feijão"=> "8.50",
    "Macarrão"=> "5.20"
];
 foreach ($produtos as $nomeProdutos => $valor) {
    echo "Nome: " . $nomeProdutos . " | Valor: " . $valor ."<br>";
 }

//06
$alunos = [
    ["nome" => "João", "nota" => 8],
    ["nome" => "Maria", "nota" => 6],
    ["nome"=> "Carlos", "nota"=> 9],
];



foreach ($alunos as $aluno) {
    foreach ($aluno as $nomeAluno => $notaAluno) {

        if ($notaAluno >= 7) {
            echo $nomeAluno . ": " . $notaAluno . "Aprovado <br>";
        }
        else{
          echo $nomeAluno . ": " . $notaAluno . "Reprovado!<br>";
        }
    }
}

?>