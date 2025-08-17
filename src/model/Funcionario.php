<?php

namespace SistemaDeFuncionarios\model;
abstract Class Funcionario implements CalcularSalario
{
    public function __construct(protected string $nome, protected string $cpf, protected string $email, protected int $salarioBase)
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->email = $email;
        $this->salarioBase = $salarioBase;
    }

    public function getNome(): string
    {
        return $this->nome;
    }
    public function getCpf(): string
    {
        return $this->cpf;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getSalarioBase(): int
    {
        return $this->salarioBase;
    }

    public function getDadosFunc(): string
    {
        $output =  "Nome: {$this->nome}" . PHP_EOL;
        $output .= "CPF: {$this->cpf}" . PHP_EOL;
        $output .= "E-mail: {$this->email}" . PHP_EOL;

        return $output;
    }

}