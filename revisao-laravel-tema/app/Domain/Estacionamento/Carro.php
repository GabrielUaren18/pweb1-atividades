<?php

declare(strict_types=1);

namespace App\Domain\Estacionamento;

class Carro extends Veiculo
{
    public function tipo(): string
    {
        return 'carro';
    }

    public function calcularTarifa(float $horas): float
    {
        // Carros pagam R$ 6,00 por hora; períodos nulos ou negativos são inválidos.
        if ($horas <= 0) {
            throw new \InvalidArgumentException('O tempo deve ser maior que zero.');
        }
        return $horas * 6.0;
    }
}
