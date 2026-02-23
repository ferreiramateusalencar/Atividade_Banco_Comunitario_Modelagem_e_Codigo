<?php
declare(strict_types=1);

require_once 'Historico.php';

class ContaBancaria
{
    private string $numero;
    private float $saldo;
    private Historico $historico;

    public function __construct(string $numero, float $saldoInicial = 0)
    {
        $this->numero = $numero;
        $this->saldo = $saldoInicial;
        $this->historico = new Historico();
    }

    public function depositar(float $valor): void
    {
        if ($valor > 0) {
            $this->saldo += $valor;
            $this->historico->adicionar(
                new Transacao("DEPOSITO", $valor)
            );
        } else {
            echo "Valor inválido para depósito.\n";
        }
    }

    public function sacar(float $valor): void
    {
        if ($valor > 0 && $this->saldo >= $valor) {
            $this->saldo -= $valor;
            $this->historico->adicionar(
                new Transacao("SAQUE", $valor)
            );
        } else {
            echo "Saque inválido.\n";
        }
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function getHistorico(): Historico
    {
        return $this->historico;
    }
}