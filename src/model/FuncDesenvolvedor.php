<?php

namespace SistemaDeFuncionarios\model;
class FuncDesenvolvedor extends Funcionario
{
    public function calcSalariofunc(): int
    {
        return $this->salarioBase * 1.8;
    }
}