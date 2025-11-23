<?php
namespace Biblioteca\Classes;

use Biblioteca\Interfaces\Reservable;

class Llibre extends Material implements Reservable {
    private int $numeroPagines;
    private ?string $usuariReserva = null;
    
    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $numeroPagines
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroPagines($numeroPagines);
    }
    
    public function calcularMulta(int $diesRetard): float {
        return $diesRetard * 0.50;
    }
    
    public function getTipus(): string {
        return "Llibre";
    }
    
    public function getNumeroPagines(): int {
        return $this->numeroPagines;
    }
    
    public function setNumeroPagines(int $pagines): void {
        if ($pagines <= 0) {
            throw new \InvalidArgumentException("El número de pàgines ha de ser major que 0");
        }
        $this->numeroPagines = $pagines;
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
        return parent::__toString() . " - {$this->numeroPagines} pàgines" . $reservaInfo;
    }
}
?>