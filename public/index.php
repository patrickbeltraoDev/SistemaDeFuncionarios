<?php
 
require "../vendor/autoload.php";

use SistemaDeFuncionarios\FuncDesenvolvedor;

$desenvolvedor = new FuncDesenvolvedor("PATRICK THIAGO MARTINS BELTRÃO", "04387542128", "patrick.beltrao@outlook.com", 4000);

echo $desenvolvedor->getDadosFunc();
echo "Salário: {$desenvolvedor->calcSalariofunc()},00";



