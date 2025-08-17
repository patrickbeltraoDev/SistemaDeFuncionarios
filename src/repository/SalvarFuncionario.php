<?php

namespace SistemaDeFuncionarios\repository;

use SistemaDeFuncionarios\model\Funcionario;

class SalvarFuncionario
{
    private static array $dadosExistente = [];
    private static string $dirBaseDados = __DIR__ . "/../dataBase/dadosFuncionarios.json";
    public static function recuperarDadosExistente(): array
    {
        if(file_exists(self::$dirBaseDados)){
            $conteudoArquivo = file_get_contents(self::$dirBaseDados);
            self::$dadosExistente = json_decode($conteudoArquivo, true) ?? [];
        } else {
            return self::$dadosExistente = [];
        }
        return self::$dadosExistente;
    }
    public function novoFuncionario(Funcionario $objFuncionario): array
    {
        $novoFuncionario = [
            "nome" => $objFuncionario->getNome(),
            "cpf" => $objFuncionario->getCpf(),
            "email" => $objFuncionario->getEmail(),
            "salarioAtual" => $objFuncionario->calcSalariofunc()
        ];
        $dados = self::recuperarDadosExistente();
        $dados[] = $novoFuncionario;
        self::$dadosExistente = $dados;
        return $dados;
    }
    public function gerarArquivoJson(array $arrDados): string
    {
        return json_encode($arrDados,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); 
    }
    public function salvarDados(string $json):void
    {
        file_put_contents(self::$dirBaseDados,  $json, LOCK_EX);
    }
}
