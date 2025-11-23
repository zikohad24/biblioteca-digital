<?php
namespace Biblioteca\Classes;

use Biblioteca\Exceptions\UsuariNoTrobatException;
use Biblioteca\Exceptions\MaterialNoDisponibleException;
use Biblioteca\Exceptions\EmailInvalidException;
use Biblioteca\Exceptions\MaterialJaPrestatException;
use Biblioteca\Interfaces\Reservable;

class Biblioteca
{
    private array $materials = [];
    private array $usuaris = [];
    private array $prestecs = [];
    private string $nom;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    // --- Gestió de materials ---
    public function afegirMaterial(Material $material): void
    {
        $this->materials[$material->getId()] = $material;
    }

    public function eliminarMaterial(int $id): bool
    {
        if (isset($this->materials[$id])) {
            unset($this->materials[$id]);
            return true;
        }
        return false;
    }

    public function cercarPerTitol(string $titol): array
    {
        return array_filter($this->materials, function($m) use ($titol) {
            return stripos($m->getTitol(), $titol) !== false;
        });
    }

    public function cercarPerAutor(string $autor): array
    {
        return array_filter($this->materials, function($m) use ($autor) {
            return stripos($m->getAutor(), $autor) !== false;
        });
    }

    public function cercarPerId(int $id): ?Material
    {
        return $this->materials[$id] ?? null;
    }

    public function llistarDisponibles(): array
    {
        return array_filter($this->materials, function($m) {
            return $m->isDisponible();
        });
    }

    public function llistarPrestat(): array
    {
        return array_filter($this->materials, function($m) {
            return !$m->isDisponible();
        });
    }

    public function llistarPerTipus(string $tipus): array
    {
        return array_filter($this->materials, function($m) use ($tipus) {
            return $m->getTipus() === $tipus;
        });
    }

    // --- Gestió de préstecs ---
    public function prestarMaterial(int $materialId, string $nomUsuari): bool
    {
        $material = $this->cercarPerId($materialId);
        $usuari = $this->cercarUsuariPerNom($nomUsuari);
        
        if (!$material) {
            throw new MaterialNoDisponibleException($materialId, "Material no trobat");
        }
        
        if (!$usuari) {
            throw new UsuariNoTrobatException($nomUsuari);
        }
        
        if (!$material->isDisponible()) {
            throw new MaterialJaPrestatException($materialId);
        }
        
        if ($material->prestar()) {
            $usuari->afegirPrestec($material);
            $prestec = new Prestec($material, $usuari);
            $this->prestecs[] = $prestec;
            return true;
        }
        
        return false;
    }

    public function retornarMaterial(int $materialId): bool
    {
        $material = $this->cercarPerId($materialId);
        
        if (!$material) {
            return false;
        }
        
        // Buscar préstec activo
        foreach ($this->prestecs as $prestec) {
            if ($prestec->getMaterial()->getId() === $materialId && $prestec->estaActiu()) {
                $material->retornar();
                $prestec->getUsuari()->eliminarPrestec($materialId);
                $prestec->retornar();
                return true;
            }
        }
        
        return false;
    }

    // --- Gestió d'usuaris ---
     public function afegirUsuari(Usuari $usuari): void {
        // Verificar si el email ya existe
        foreach ($this->usuaris as $usuariExistente) {
            if ($usuariExistente->__get('email') === $usuari->__get('email')) {
                throw new EmailInvalidException($usuari->__get('email'), "Aquest email ja està registrat");
            }
        }
        
        $this->usuaris[$usuari->getId()] = $usuari;
    }

    public function cercarUsuariPerNom(string $nom): ?Usuari {
        foreach ($this->usuaris as $usuari) {
            if ($usuari->getNom() === $nom) {
                return $usuari;
            }
        }
        return null;
    }

    public function cercarUsuariPerId(int $id): ?Usuari {
        return $this->usuaris[$id] ?? null;
    }

    public function cercarUsuariPerEmail(string $email): ?Usuari {
        foreach ($this->usuaris as $usuari) {
            if ($usuari->__get('email') === $email) {
                return $usuari;
            }
        }
        return null;
    }

    public function eliminarUsuari(int $id): bool {
        if (!isset($this->usuaris[$id])) {
            return false;
        }
        
        // Verificar que el usuario no tenga materiales prestados
        $usuari = $this->usuaris[$id];
        if ($usuari->getNumeroMaterialsPrestat() > 0) {
            throw new \RuntimeException("No es pot eliminar l'usuari perquè té materials prestats");
        }
        
        unset($this->usuaris[$id]);
        return true;
    }


    // --- Getters ---
    public function getMaterials(): array { return $this->materials; }
    public function getUsuaris(): array { return $this->usuaris; }
    public function getPrestecs(): array { return $this->prestecs; }
    public function getNom(): string { return $this->nom; }

    // --- Mètodes dinàmics amb __call ---
    public function __call($name, $arguments)
    {
        if (preg_match('/^get(Llibres|Revistes|DVDs)$/', $name, $matches)) {
            $tipus = match($matches[1]) {
                'Llibres' => 'Llibre',
                'Revistes' => 'Revista',
                'DVDs' => 'DVD',
                default => null
            };
            
            if ($tipus) {
                return $this->llistarPerTipus($tipus);
            }
        }
        
        throw new \BadMethodCallException("Mètode $name no existeix");
    }

    // --- Estadístiques ---
    public function obtenirEstadistiques(): array
    {
        $total = count($this->materials);
        $disponibles = count($this->llistarDisponibles());
        $prestats = count($this->llistarPrestat());
        $perTipus = [
            'Llibre' => count($this->llistarPerTipus('Llibre')),
            'Revista' => count($this->llistarPerTipus('Revista')),
            'DVD' => count($this->llistarPerTipus('DVD'))
        ];

        return [
            'total' => $total,
            'disponibles' => $disponibles,
            'prestats' => $prestats,
            'perTipus' => $perTipus,
            'total_usuaris' => count($this->usuaris),
            'prestecs_actius' => count(array_filter($this->prestecs, function($p) { 
                return $p->estaActiu(); 
            }))
        ];
    }
    
    public function getPrestecsActius(): array {
        return array_filter($this->prestecs, function($p) {
            return $p->estaActiu();
        });
    }
    
    public function crearReserva(int $materialId, int $usuariId): bool {
        $material = $this->cercarPerId($materialId);
        $usuari = $this->cercarUsuariPerId($usuariId);
        
        if (!$material || !$usuari) {
            return false;
        }
        
        if ($material instanceof Reservable) {
            return $material->reservar($usuari->getNom());
        }
        
        return false;
    }
    
    public function getReservesActives(): array {
        $reserves = [];
        foreach ($this->materials as $material) {
            if ($material instanceof Reservable && $material->estaReservat()) {
                $reserves[] = [
                    'material' => $material,
                    'usuari' => $material->getUsuariReserva()
                ];
            }
        }
        return $reserves;
    }
}
?>