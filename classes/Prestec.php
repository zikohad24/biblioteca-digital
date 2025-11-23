<?php
namespace Biblioteca\Classes;

class Prestec {
    private Material $material;
    private Usuari $usuari;
    private \DateTime $dataPrestec;
    private ?\DateTime $dataRetorn = null;
    private int $diesLimitPrestec;
    
    public function __construct(Material $material, Usuari $usuari, int $diesLimit = 14) {
        $this->material = $material;
        $this->usuari = $usuari;
        $this->dataPrestec = new \DateTime();
        $this->diesLimitPrestec = $diesLimit;
    }
    
    public function retornar(): void {
        $this->dataRetorn = new \DateTime();
    }
    
    public function calcularDiesRetard(): int {
        $dataLimit = clone $this->dataPrestec;
        $dataLimit->modify("+{$this->diesLimitPrestec} days");
        $ara = new \DateTime();
        
        if ($this->dataRetorn !== null) {
            $dataComparacio = $this->dataRetorn;
        } else {
            $dataComparacio = $ara;
        }
        
        if ($dataComparacio > $dataLimit) {
            $diferencia = $dataComparacio->diff($dataLimit);
            return (int)$diferencia->format('%a');
        }
        
        return 0;
    }
    
    public function calcularMulta(): float {
        $diesRetard = $this->calcularDiesRetard();
        return $this->material->calcularMulta($diesRetard);
    }
    
    public function estaVençut(): bool {
        return $this->calcularDiesRetard() > 0;
    }
    
    public function getDiesPendents(): int {
        $dataLimit = clone $this->dataPrestec;
        $dataLimit->modify("+{$this->diesLimitPrestec} days");
        $ara = new \DateTime();
        
        $diferencia = $ara->diff($dataLimit);
        $dies = (int)$diferencia->format('%r%a');
        
        return $dies;
    }
    
    // Getters
    public function getMaterial(): Material { return $this->material; }
    public function getUsuari(): Usuari { return $this->usuari; }
    public function getDataPrestec(): \DateTime { return $this->dataPrestec; }
    public function getDataRetorn(): ?\DateTime { return $this->dataRetorn; }
    public function getDiesLimitPrestec(): int { return $this->diesLimitPrestec; }
    
    public function estaActiu(): bool {
        return $this->dataRetorn === null;
    }
}
?>