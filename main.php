<?php
declare(strict_types=1);

require_once 'src/Banco.php';

echo "=== SISTEMA BANCO COMUNITÁRIO ===\n\n";

$banco = new Banco();

$conta1 = $banco->abrirConta(100);
$conta2 = $banco->abrirConta();

echo "Conta 1 criada com número: " . $conta1->getNumero() . "\n";
echo "Conta 2 criada com número: " . $conta2->getNumero() . "\n\n";

$conta1->depositar(50);
$conta1->sacar(30);

$conta2->depositar(200);

echo "=== EXTRATO CONTA 1 ===\n";
$conta1->getHistorico()->mostrarExtrato();
echo "Saldo atual: R$ " . number_format($conta1->getSaldo(), 2) . "\n\n";

echo "=== EXTRATO CONTA 2 ===\n";
$conta2->getHistorico()->mostrarExtrato();
echo "Saldo atual: R$ " . number_format($conta2->getSaldo(), 2) . "\n\n";

echo "Total de contas criadas: " . Banco::getTotalContas() . "\n\n";

echo "=== TESTE PRIMITIVO (CÓPIA POR VALOR) ===\n";

$a = 10;
$b = $a;
$b = 20;

echo "Valor de a: $a\n";
echo "Valor de b: $b\n\n";


echo "=== TESTE OBJETO (REFERÊNCIA) ===\n";

$obj1 = $conta1;
$obj2 = $obj1;

$obj2->depositar(10);

echo "Saldo da conta1 após alterar obj2: R$ " .
     number_format($conta1->getSaldo(), 2) . "\n";