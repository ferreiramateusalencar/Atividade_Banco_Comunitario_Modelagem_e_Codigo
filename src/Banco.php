<?php
declare(strict_types=1);

require_once 'ContaBancaria.php';

class Banco
{
    private static int $totalContas = 0;
    private array $contas = [];

    public function abrirConta(float $saldoInicial = 0): ContaBancaria
    {
        $numero = (string) rand(1000, 9999);

        $conta = new ContaBancaria($numero, $saldoInicial);
        $this->contas[] = $conta;

        self::$totalContas++;

        return $conta;
    }

    public static function getTotalContas(): int
    {
        return self::$totalContas;
    }
}