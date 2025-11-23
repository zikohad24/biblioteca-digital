<?php
namespace Biblioteca\Exceptions;

class EmailInvalidException extends \Exception {
    private string $email;
    
    public function __construct(string $email, string $message = "Email invàlid") {
        $this->email = $email;
        parent::__construct($message);
    }
    
    public function getEmail(): string {
        return $this->email;
    }
}