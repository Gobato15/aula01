    <?php
    echo "<h1>Olá PHP!</h1>";
 $nome ="mauricio";
 $escola = "Senac";
 $ano = 2025;   
    
 
 echo "Ola $nome! Bem - vindo ao $escola - Turma $ano.<br>";


 $v1 = 2;
 $v2 = 3;

 echo "A soma de ". $v1. "+" .$v2 . "=" . ($v1 + $v2);

$carros =array(                                                                         
   "Palio",
   "Gol",
   "Fiesta",
   "Kwid Preto do Andrey"
);

var_dump($carros[2]);


$n1 = 1;
$n2 = "1";

echo "<br>";
var_dump($n1);
var_dump($n2);

if($n1 != $n2){
    echo "Iguais";
}else{
    echo "Diferente";
}



 