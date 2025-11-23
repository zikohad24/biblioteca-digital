<?php
namespace Biblioteca\Classes;

use Biblioteca\Interfaces\Reservable;

class DVD extends Material implements Reservable {
    private int $duracio;
    private ?string $usuariReserva = null;
    
    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $duracio
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setDuracio($duracio);
    }
    
    public function calcularMulta(int $diesRetard): float {
        return $diesRetard * 1.00;
    }
    
    public function getTipus(): string {
        return "DVD";
    }
    
    public function getDuracio(): int {
        return $this->duracio;
    }
    
    public function setDuracio(int $minuts): void {
        if ($minuts <= 0) {
            throw new \InvalidArgumentException("La durada ha de ser major que 0 minuts");
        }
        $this->duracio = $minuts;
    }
    
    public function getDuracioFormatada(): string {
        $hores = floor($this->duracio / 60);
        $minuts = $this->duracio % 60;
        return "{$hores}h {$minuts}min";
    }
    
    // Implementación de Reservable
    public function reservar(string $nomUsuari): bool {
        if ($this->usuariReserva !== null) {
            return false;
        }
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio('reservat', "Reservat per $nomUsuari");
        return true;
    }
    
    public function cancelarReserva(): bool {
        if ($this->usuariReserva === null) {
            return false;
        }
        $this->registrarAccio('reserva_cancel·lada', "Reserva cancel·lada per {$this->usuariReserva}");
        $this->usuariReserva = null;
        return true;
    }
    
    public function estaReservat(): bool {
        return $this->usuariReserva !== null;
    }
    
    public function getUsuariReserva(): ?string {
        return $this->usuariReserva;
    }
    
    public function __toString(): string {
        $reservaInfo = $this->estaReservat() ? " - Reservat per: {$this->usuariReserva}" : "";
        return parent::__toString() . " - {$this->getDuracioFormatada()}" . $reservaInfo;
    }
}
?>