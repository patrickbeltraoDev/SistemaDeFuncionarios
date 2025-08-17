<?php

abstract Class Funcionario implements CalcularSalario
{
    public function __construct(private readonly string $nome, private readonly string $cpf, private string $email, private int $salario)
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->email = $email;
        $this->salario = $salario;
    }
}