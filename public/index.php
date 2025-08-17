<?php
 
require "../vendor/autoload.php";

use SistemaDeFuncionarios\model\FuncDesenvolvedor;
use SistemaDeFuncionarios\model\FuncAdministracao;
use SistemaDeFuncionarios\model\FuncVendedor;
use SistemaDeFuncionarios\repository\SalvarFuncionario;

$desenvolvedor  = new FuncDesenvolvedor("PATRICK THIAGO MARTINS BELTRÃO", "04387542128", "patrick.beltrao@outlook.com", 4000);
$administrativa = new FuncAdministracao("THAIS SENA MOREIRA", "01143003136", "thaissenamoreira@gmail.com", 3000);
$vendedor = new FuncVendedor("PAULO QUEIROZ", "0900033333", "paulo.queiroz@gmail.com", 3000, 1400);

// echo $desenvolvedor->getDadosFunc();
// echo "Salário: {$desenvolvedor->calcSalariofunc()},00";

$salvar = new SalvarFuncionario();
// var_dump($salvar->recuperarDadosExistente());
// $salvar->salvarDados($salvar->gerarArquivoJson($salvar->novoFuncionario($desenvolvedor)));
// $salvar->salvarDados($salvar->gerarArquivoJson($salvar->novoFuncionario($administrativa)));
$salvar->salvarDados($salvar->gerarArquivoJson($salvar->novoFuncionario($vendedor)));


