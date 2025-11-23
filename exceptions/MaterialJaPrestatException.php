<?php
namespace Biblioteca\Exceptions;

class MaterialJaPrestatException extends \Exception {
    private int $materialId;
    
    public function __construct(int $materialId, string $message = "Material ja prestat") {
        $this->materialId = $materialId;
        parent::__construct($message);
    }
    
    public function getMaterialId(): int {
        return $this->materialId;
    }
}