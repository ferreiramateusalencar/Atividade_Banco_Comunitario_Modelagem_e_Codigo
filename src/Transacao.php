<?php
declare(strict_types=1);

class Transacao
{
    private string $tipo;
    private float $valor;
    private DateTime $data;

    public function __construct(string $tipo, float $valor)
    {
        $this->tipo = $tipo;
        $this->valor = $valor;
        $this->data = new DateTime();
    }

    public function mostrar(): string
    {
        return $this->tipo . " | R$ " .
               number_format($this->valor, 2) .
               " | " . $this->data->format("d/m/Y H:i:s");
    }
}