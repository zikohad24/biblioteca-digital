<?php
namespace Biblioteca\Classes;

use Biblioteca\Traits\Auditoria;

abstract class Material
{
    use Auditoria;

    protected int $id;
    protected string $titol;
    protected string $autor;
    protected int $anyPublicacio;
    protected bool $disponible = true;

    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio
    ) {
        $this->id = $id;
        $this->titol = $titol;
        $this->autor = $autor;
        $this->anyPublicacio = $anyPublicacio;

        // Registrar acció de creació
        $this->registrarAccio('creat', "Material ID {$this->id} creat");
    }

    // Mètodes abstractes que han d'implementar les classes filles
    abstract public function calcularMulta(int $diesRetard): float;
    abstract public function getTipus(): string;

    // Mètodes concrets
    public function prestar(): bool
    {
        if (!$this->disponible) {
            return false;
        }
        $this->disponible = false;
        $this->registrarAccio('prestat', "ID {$this->id}");
        return true;
    }

    public function retornar(): void
    {
        $this->disponible = true;
        $this->registrarAccio('retornat', "ID {$this->id}");
    }

    public function __toString(): string
    {
        return sprintf(
            "[%d] %s — %s (%d) — %s",
            $this->id,
            $this->titol,
            $this->autor,
            $this->anyPublicacio,
            $this->disponible ? 'Disponible' : 'Prestat'
        );
    }

    // --- Getters públics ---
    public function getId(): int { return $this->id; }
    public function getTitol(): string { return $this->titol; }
    public function getAutor(): string { return $this->autor; }
    public function getAnyPublicacio(): int { return $this->anyPublicacio; }
    public function isDisponible(): bool { return $this->disponible; }

    // --- Setters opcionals ---
    public function setTitol(string $titol): void { $this->titol = $titol; }
    public function setAutor(string $autor): void { $this->autor = $autor; }
    public function setAnyPublicacio(int $any): void { $this->anyPublicacio = $any; }
    public function setDisponible(bool $disponible): void { $this->disponible = $disponible; }
}
?>