<?php

namespace SistemaDeFuncionarios\model;

class FuncAdministracao extends Funcionario
{
        public function calcSalariofunc(): int
    {
        return $this->salarioBase * 1.2;
    }
}