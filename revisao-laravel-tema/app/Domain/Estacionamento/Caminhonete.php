<?php

declare(strict_types=1);

namespace App\Domain\Estacionamento;

class Caminhonete extends Veiculo
{
    public function tipo(): string
    {
        return 'caminhonete';
    }

    public function calcularTarifa(float $horas): float
    {
        // Caminhonetes pagam R$ 8,00 por hora; períodos nulos ou negativos são inválidos.
        if ($horas <= 0) {
            throw new \InvalidArgumentException('O tempo deve ser maior que zero.');
        }
        return $horas * 8.0;
    }
}
