<?php 

$alunos = [
    ["nome" => "João", "nota" => 8],
    ["nome" => "Maria", "nota" => 6],
    ["nome"=> "Carlos", "nota"=> 9],
];


foreach ($alunos as $aluno) {   

            echo " Nome: " . $aluno['nome'];
            echo " Nota: " . $aluno['nota'];

        if ($aluno['nota'] >= 7) {
            echo " Aprovado <br>";
        }
        else{
          echo " Reprovado!<br>";
        }
    }




?> 