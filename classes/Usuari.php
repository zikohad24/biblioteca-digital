<?php
namespace Biblioteca\Classes;

use Biblioteca\Exceptions\EmailInvalidException;

class Usuari {
    private string $nom;
    private string $email;
    private array $materialsPrestat = [];
    private \DateTime $dataRegistre;
    private static int $nextId = 1;
    private int $id;
    
    public function __construct(string $nom, string $email) {
        $this->id = self::$nextId++;
        
        // Primero validar, luego asignar
        $this->validarDades($nom, $email);
        
        $this->nom = $nom;
        $this->email = $email;
        $this->dataRegistre = new \DateTime();
    }
    
    private function validarDades(string $nom, string $email): void {
        // Validar nombre
        if (empty(trim($nom))) {
            throw new \InvalidArgumentException("El nom no pot estar buit");
        }
        
        // Validar email
        if (!$this->validarEmail($email)) {
            throw new EmailInvalidException($email);
        }
    }
    
    private function validarEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    // Mètodes màgics
    public function __get(string $propietat): mixed {
        return match($propietat) {
            'nom', 'email', 'dataRegistre', 'id' => $this->$propietat,
            'materialsPrestat' => $this->getMaterialsPrestat(),
            default => throw new \InvalidArgumentException("Propietat $propietat no accessible")
        };
    }
    
    public function __set(string $propietat, mixed $valor): void {
        if ($propietat === 'email') {
            if (!$this->validarEmail($valor)) {
                throw new EmailInvalidException($valor);
            }
            $this->email = $valor;
        } else {
            throw new \InvalidArgumentException("Propietat $propietat no modificable");
        }
    }
    
    public function __sleep(): array {
        return ['id', 'nom', 'email', 'dataRegistre'];
    }
    
    public function __wakeup(): void {
        // Reconstruir cualquier estado necesario
    }
    
    public function __toString(): string {
        return "Usuari: {$this->nom} ({$this->email}) - Registrat: {$this->dataRegistre->format('Y-m-d')}";
    }
    
    // Gestió de préstecs
    public function afegirPrestec(Material $material): void {
        $this->materialsPrestat[$material->getId()] = $material;
    }
    
    public function eliminarPrestec(int $materialId): void {
        unset($this->materialsPrestat[$materialId]);
    }
    
    public function getMaterialsPrestat(): array {
        return $this->materialsPrestat;
    }
    
    public function getNumeroMaterialsPrestat(): int {
        return count($this->materialsPrestat);
    }
    
    // Getters
    public function getId(): int {
        return $this->id;
    }
    
    public function getNom(): string {
        return $this->nom;
    }
    
    // Método para resetear el contador (útil para testing)
    public static function resetNextId(): void {
        self::$nextId = 1;
    }
}
?>