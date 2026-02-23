<?php
declare(strict_types=1);

require_once 'Transacao.php';

class Historico
{
    private array $transacoes = [];

    public function adicionar(Transacao $t): void
    {
        $this->transacoes[] = $t;
    }

    public function mostrarExtrato(): void
    {
        echo "Extrato:\n";

        if (empty($this->transacoes)) {
            echo "Nenhuma transação.\n";
            return;
        }

        foreach ($this->transacoes as $t) {
            echo $t->mostrar() . "\n";
        }
    }
}