<?php

    namespace SistemaDeFuncionarios\model;

use Override;

    class FuncVendedor extends Funcionario
    {
        private int $comissao;
        public function __construct(string $nome, string $cpf, string $email, int $salarioBase, int $comissao)
        {
            parent::__construct($nome, $cpf, $email, $salarioBase);
            $this->comissao = $comissao;
        }

        #[Override]
        public function calcSalariofunc(): int
        {
            return $this->salarioBase + $this->comissao;
        }
    }