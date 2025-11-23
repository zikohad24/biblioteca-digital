<?php
namespace Biblioteca\Exceptions;

class UsuariNoTrobatException extends \Exception {
    private string $nomUsuari;
    
    public function __construct(string $nomUsuari, string $message = "Usuari no trobat") {
        $this->nomUsuari = $nomUsuari;
        parent::__construct($message);
    }
    
    public function getNomUsuari(): string {
        return $this->nomUsuari;
    }
}