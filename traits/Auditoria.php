<?php
namespace Biblioteca\Traits;

trait Auditoria {
    private array $historial = [];
    
    public function registrarAccio(string $accio, string $detalls = ''): void {
        $this->historial[] = [
            'timestamp' => date('Y-m-d H:i:s'),
            'accio' => $accio,
            'detalls' => $detalls
        ];
    }
    
    public function obtenirHistorial(): array {
        return $this->historial;
    }
    
    public function obtenirUltimaAccio(): ?array {
        return empty($this->historial) ? null : end($this->historial);
    }
    
    public function netajarHistorial(): void {
        $this->historial = [];
    }
}
?>