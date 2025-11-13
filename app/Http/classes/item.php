<?php

namespace App\Http\Classes;
use App\Http\Classes;

class Item {
    private string $nome;
    private float $peso;
    
    public function __construct(string $nome, float $peso) {
        $this->nome = $nome;
        $this->peso = $peso;
    }
    
    public function usar(): void {
        echo "Usando o item: {$this->nome}\n";
    }
    
    public function getNome(): string {
        return $this->nome;
    }
    
    public function getPeso(): float {
        return $this->peso;
    }
}